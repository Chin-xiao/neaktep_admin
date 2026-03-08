<?php

namespace App\Filament\Resources\MonthlySalesChartResource\Widgets;

use Filament\Widgets\ChartWidget;

class MonthlySalesChart extends ChartWidget
{
    protected static ?string $heading = 'Monthly Sales';

    // Set a fixed height to maintain the "Dashboard Concept" proportions
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Clothing',
                    'data' => [42, 52, 16, 55, 59, 45, 41, 32, 26, 44, 51, 42, 56],
                    'backgroundColor' => '#6ee7b7', // Mint Green from concept
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Food Products',
                    'data' => [6, 12, 4, 7, 5, 9, 13, 4, 3, 5, 6, 7, 4],
                    'backgroundColor' => '#3b82f6', // Concept Blue
                    'borderRadius' => 6,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        // Changed to bar to match the concept's vertical volume look
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'stacked' => true, // Stacks the blue on top of green
                    'grid' => [
                        'display' => true,
                        'drawBorder' => false,
                        'color' => '#f1f5f9',
                    ],
                ],
                'x' => [
                    'stacked' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
