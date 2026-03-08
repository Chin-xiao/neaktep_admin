<?php

namespace App\Filament\Widgets;

use App\Models\Hotel;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class TopHotelsTable extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Top Performing Hotels';

    public function table(Table $table): Table
    {
        $viewType = $this->filters['view_type'] ?? 'day';
        $selectedMonth = $this->filters['active_month'] ?? now()->format('m');
        $currentYear = now()->year;

        $query = Hotel::query()
            ->select('hotels.id', 'hotels.name', 'hotels.location', DB::raw('SUM(bookings.total_price) as total_revenue'))
            ->join('bookings', 'hotels.id', '=', 'bookings.hotel_id')
            ->whereYear('bookings.created_at', $currentYear);

        if ($viewType === 'day') {
            $query->whereRaw('TO_CHAR(bookings.created_at, \'MM\') = ?', [$selectedMonth]);
        }

        $query->groupBy('hotels.id', 'hotels.name', 'hotels.location')
              ->orderByDesc('total_revenue')
              ->limit(5);

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Hotel Name')
                    ->weight('bold')
                    ->searchable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('Location')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Total Revenue')
                    ->money('USD')
                    ->sortable()
                    ->color('success')
                    ->alignEnd(),
            ])
            ->paginated(false);
    }
}
