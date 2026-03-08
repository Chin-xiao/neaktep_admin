<?php

namespace App\Filament\Resources\DepartmentSalesChartResource\Widgets;

use Filament\Widgets\ChartWidget;

class DepartmentSalesChart extends ChartWidget
{
    protected static ?string $heading = 'Department Sales';

    // Maintains the "Concept" proportions
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Sales by Category',
                    // Data values matching the visual distribution
                    'data' => [25, 25, 25, 15, 10],
                    'backgroundColor' => [
                        '#6ee7b7', // Mint Green
                        '#3b82f6', // Concept Blue
                        '#fbbf24', // Yellow
                        '#f43f5e', // Red
                        '#8b5cf6', // Purple
                    ],
                    'hoverOffset' => 4,
                    'borderWidth' => 2,
                    'borderColor' => '#ffffff', // Clean separation
                ],
            ],
            'labels' => ['Clothing', 'Food Products', 'Electronics', 'Kitchen Utility', 'Gardening'],
        ];
    }

    protected function getType(): string
    {
        // Changed to doughnut to match the concept's ring style
        return 'doughnut';
    }

    protected function getOptions(): array
{
    return [
        'cutout' => '70%',
        'scales' => [
            'x' => ['display' => false], // Remove the background grid lines
            'y' => ['display' => false], // Remove the background grid lines
        ],
        'plugins' => [
            'legend' => [
                'display' => true,
                'position' => 'left',
            ],
        ],
    ];
}
}
