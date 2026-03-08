<?php

namespace App\Filament\Widgets;

use App\Models\Hotel;
use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $viewType = $this->filters['view_type'] ?? 'day';
        $selectedMonth = $this->filters['active_month'] ?? now()->format('m');
        $currentYear = now()->year;

        $bookingQuery = Booking::query()->whereYear('created_at', $currentYear);

        if ($viewType === 'day') {
            $bookingQuery->whereRaw('TO_CHAR(created_at, \'MM\') = ?', [$selectedMonth]);
        }

        // 1. Calculate Real Total Revenue
        $totalRevenue = (clone $bookingQuery)->sum('total_price') ?? 0;

        // 2. Hotel Booking Total (Overall Volume)
        $totalBookings = (clone $bookingQuery)->count();

        // 3. Pending
        $pendingBookings = (clone $bookingQuery)->where('status', 'pending')->count();

        // 4. Canceled
        $canceledBookings = (clone $bookingQuery)->where('status', 'canceled')->count();

        return [
            // Total Hotels
            Stat::make('Total Hotels', Hotel::count())
                ->description('All properties in system')
                ->descriptionIcon('heroicon-m-building-office', IconPosition::Before)
                ->color('primary')
                ->extraAttributes([
                    'class' => 'rounded-[2rem] shadow-sm border border-gray-100 bg-white',
                ]),

            // Hotel Booking Total
            Stat::make('Hotel Booking Total', $totalBookings)
                ->description($viewType === 'day' ? 'Bookings this month' : 'Bookings this year')
                ->descriptionIcon('heroicon-m-calendar-days', IconPosition::Before)
                ->color('info')
                ->extraAttributes([
                    'class' => 'rounded-[2rem] shadow-sm border border-gray-100 bg-white',
                ]),

            // Real-Time Total Revenue
            Stat::make('Total Revenue', '$' . number_format($totalRevenue, 2))
                ->description($viewType === 'day' ? 'Revenue this month' : 'Revenue this year')
                ->descriptionIcon('heroicon-m-currency-dollar', IconPosition::Before)
                ->chart([7, 3, 10, 5, 15, 8, 20]) // Sparkline from concept
                ->color('success')
                ->extraAttributes([
                    'class' => 'rounded-[2rem] shadow-sm border border-gray-100 bg-white',
                ]),

            // Pending Bookings
            Stat::make('Pending Bookings', $pendingBookings)
                ->description('Requires attention')
                ->descriptionIcon('heroicon-m-clock', IconPosition::Before)
                ->color('warning')
                ->extraAttributes([
                    'class' => 'rounded-[2rem] shadow-sm border border-gray-100 bg-white',
                ]),

            // Canceled Bookings
            Stat::make('Canceled Bookings', $canceledBookings)
                ->description('Lost revenue')
                ->descriptionIcon('heroicon-m-x-circle', IconPosition::Before)
                ->color('danger')
                ->extraAttributes([
                    'class' => 'rounded-[2rem] shadow-sm border border-gray-100 bg-white',
                ]),
        ];
    }
}
