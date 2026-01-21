<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotelResource\Pages;
use App\Models\Hotel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Navigation\NavigationItem; // Required for custom sidebar links

class HotelResource extends Resource
{
    protected static ?string $model = Hotel::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    // --- SIDEBAR FORCE: This ensures the link appears even if auto-discovery fails ---
    public static function getNavigationItems(): array
{
    return [
        NavigationItem::make('Hotels')
            ->group('Management')
            ->icon('heroicon-o-building-office-2')
            ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.hotels.index'))
            ->url(static::getUrl('index')),

        NavigationItem::make('Hotel Analytics')
            ->group('Management')
            ->icon('heroicon-o-presentation-chart-line')
            ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.hotels.dashboard'))
            ->url(static::getUrl('dashboard')),
    ];
}

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Hotel Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('location')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('$')
                            ->required(),

                        Forms\Components\TextInput::make('rating')
                            ->numeric()
                            ->default(0.0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.1),

                        Forms\Components\TextInput::make('image_url')
                            ->url()
                            ->placeholder('https://images.unsplash.com/...')
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_popular')
                            ->label('Most Popular Hotel'),

                        Forms\Components\Toggle::make('is_best_today')
                            ->label('Best Today Selection'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Preview')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('location')
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->money('usd')
                    ->sortable(),

                Tables\Columns\TextColumn::make('rating')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_best_today')
                    ->label('Best Today')
                    ->boolean(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHotels::route('/'),
            'create' => Pages\CreateHotel::route('/create'),
            'edit' => Pages\EditHotel::route('/{record}/edit'),
            // This route must exist for the sidebar link to function
            'dashboard' => Pages\HotelDashboard::route('/analytics'),
        ];
    }
}
