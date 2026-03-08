<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Models\Booking;
use Illuminate\Support\Carbon;

class BookingCountChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Booking Volume Analysis';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $viewType = $this->filters['view_type'] ?? 'day';
        $selectedMonth = $this->filters['active_month'] ?? now()->format('m');
        $currentYear = now()->year;

        $chartData = [];
        $labels = [];

        if ($viewType === 'day') {
            // COUNT bookings instead of SUM revenue (Specific Month)
            $data = Booking::selectRaw('COUNT(id) as total, TO_CHAR(created_at, \'DD\') as day')
                ->whereYear('created_at', $currentYear)
                ->whereRaw('TO_CHAR(created_at, \'MM\') = ?', [$selectedMonth])
                ->groupBy('day')
                ->orderBy('day')
                ->get();

            $daysInMonth = Carbon::create($currentYear, $selectedMonth)->daysInMonth;

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $dayLabel = str_pad($i, 2, '0', STR_PAD_LEFT);
                $labels[] = $dayLabel;
                $chartData[] = $data->where('day', $dayLabel)->first()?->total ?? 0;
            }
            $datasetLabel = 'Total Bookings (Daily Count)';
        } else {
            // MONTHLY VIEW LOGIC (Full Year)
            $data = Booking::selectRaw('COUNT(id) as total, TO_CHAR(created_at, \'Mon\') as label, TO_CHAR(created_at, \'MM\') as month_num')
                ->whereYear('created_at', $currentYear)
                ->groupBy('label', 'month_num')
                ->orderBy('month_num')
                ->get();

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            foreach ($labels as $monthName) {
                $chartData[] = $data->where('label', $monthName)->first()?->total ?? 0;
            }
            $datasetLabel = 'Total Bookings (Monthly Count)';
        }

        return [
            'datasets' => [
                [
                    'label' => $datasetLabel,
                    'data' => $chartData,
                    'fill' => 'start',
                    'borderColor' => '#10b981', // Green color for contrast
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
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
}
