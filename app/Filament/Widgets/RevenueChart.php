<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Models\Booking;
use Illuminate\Support\Carbon;

class RevenueChart extends ChartWidget
{
    use InteractsWithPageFilters; // Important: Connects to your Dashboard dropdowns

    protected static ?string $heading = 'Revenue Performance';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        // 1. Get filter values from the Dashboard Page
        $viewType = $this->filters['view_type'] ?? 'day';
        $selectedMonth = $this->filters['active_month'] ?? now()->format('m');
        $currentYear = now()->year;

        $chartData = [];
        $labels = [];

        if ($viewType === 'day') {
            // --- DAILY VIEW LOGIC (Specific Month) ---
            $data = Booking::query()
                ->selectRaw('SUM(total_price) as total, TO_CHAR(created_at, \'DD\') as day')
                ->whereYear('created_at', $currentYear)
                ->whereRaw('TO_CHAR(created_at, \'MM\') = ?', [$selectedMonth])
                ->groupBy('day')
                ->orderBy('day')
                ->get();

            $daysInMonth = Carbon::create($currentYear, $selectedMonth)->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $dayLabel = str_pad($i, 2, '0', STR_PAD_LEFT);
                $labels[] = $dayLabel;
                // Prevents breaks in the line by defaulting to 0
                $chartData[] = (float) ($data->where('day', $dayLabel)->first()?->total ?? 0);
            }
            $datasetLabel = 'Daily Revenue ($)';
        } else {
            // --- MONTHLY VIEW LOGIC (Full Year) ---
            $data = Booking::query()
                ->selectRaw('SUM(total_price) as total, TO_CHAR(created_at, \'Mon\') as label, TO_CHAR(created_at, \'MM\') as month_num')
                ->whereYear('created_at', $currentYear)
                ->groupBy('label', 'month_num')
                ->orderBy('month_num')
                ->get();

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            foreach ($labels as $monthName) {
                $chartData[] = (float) ($data->where('label', $monthName)->first()?->total ?? 0);
            }
            $datasetLabel = 'Monthly Revenue ($)';
        }

        return [
            'datasets' => [
                [
                    'label' => $datasetLabel,
                    'data' => $chartData,
                    'fill' => 'start',
                    'borderColor' => '#3b82f6', // The blue color from your screenshot
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => '#f1f5f9'],
                ],
                'x' => [
                    'grid' => ['display' => false],
                ],
            ],
            'plugins' => [
                'legend' => ['display' => false],
            ],
        ];
    }
}
