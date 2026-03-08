<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotelResource\Pages;
use App\Models\Hotel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Navigation\NavigationItem;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;

class HotelResource extends Resource
{
    protected static ?string $model = Hotel::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    /**
     * Sidebar navigation items.
     */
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

    /**
     * Form schema for creating and editing hotels.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                    ->schema([
                        // Main content column
                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('Property Information')
                                    ->description('Identify the property and its exact location.')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g. Hotel Siem Reap'),

                                        Forms\Components\TextInput::make('location')
                                            ->required() // Mandatory for app mapping
                                            ->maxLength(255)
                                            ->prefixIcon('heroicon-m-map-pin')
                                            ->placeholder('Phnom Penh, Cambodia')
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('latitude')
                                            ->numeric()
                                            ->maxLength(255)
                                            ->placeholder('e.g. 11.5564'),

                                        Forms\Components\TextInput::make('longitude')
                                            ->numeric()
                                            ->maxLength(255)
                                            ->placeholder('e.g. 104.9282'),

                                        Forms\Components\Textarea::make('description')
                                            ->label('Property Overview')
                                            ->required() // Mandatory for app detail screen
                                            ->placeholder('Enter detailed description for Flutter app...')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                // Room Management Repeater
                                Forms\Components\Section::make('Room Management')
                                    ->description('Define room types, beds, and bathrooms for booking.')
                                    ->schema([
                                        Forms\Components\Repeater::make('rooms')
                                            ->schema([
                                                Forms\Components\TextInput::make('room_type')
                                                    ->label('Room Name')
                                                    ->required()
                                                    ->placeholder('e.g. Deluxe Suite')
                                                    ->columnSpan(2),

                                                Forms\Components\Select::make('bed_configuration')
                                                    ->options([
                                                        'single' => 'Single Bed',
                                                        'double' => 'Double Bed',
                                                        'queen' => 'Queen Bed',
                                                        'king' => 'King Bed',
                                                        'twin' => 'Twin Beds',
                                                    ])
                                                    ->required(),

                                                // New Inventory Details
                                                Forms\Components\TextInput::make('beds')
                                                    ->label('Bed Count')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->prefixIcon('heroicon-m-stop'),

                                                Forms\Components\TextInput::make('bathrooms')
                                                    ->label('Bathroom Count')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->prefixIcon('heroicon-m-sparkles'),

                                                Forms\Components\TextInput::make('price')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->required()
                                                    ->default(0),

                                                Forms\Components\TextInput::make('count')
                                                    ->label('Total Rooms')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required(),
                                            ])
                                            ->columns(3)
                                            ->minItems(1)
                                            ->collapsible()
                                            ->cloneable()
                                            ->itemLabel(fn (array $state): ?string => $state['room_type'] ?? null),
                                    ]),
                            ])
                            ->columnSpan(2),

                        // Sidebar column
                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('App Visibility')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_popular')
                                            ->label('Featured Popular')
                                            ->onIcon('heroicon-s-star')
                                            ->offIcon('heroicon-o-star')
                                            ->onColor('success'),

                                        Forms\Components\Toggle::make('is_best_today')
                                            ->label('Best Today Deal')
                                            ->onIcon('heroicon-s-fire')
                                            ->offIcon('heroicon-o-fire')
                                            ->onColor('warning'),
                                    ]),

                                Forms\Components\Section::make('Media & Quality')
                                    ->schema([
                                        Forms\Components\TextInput::make('rating')
                                            ->numeric()
                                            ->default(0.0)
                                            ->step(0.1)
                                            ->suffixIcon('heroicon-m-star'),

                                        Forms\Components\TextInput::make('image_url')
                                            ->label('Thumbnail URL')
                                            ->required() // Mandatory for app UI list
                                            ->url()
                                            ->suffixIcon('heroicon-m-photo'),
                                    ]),

                                // Categorized Facilities
                                Forms\Components\Section::make('Hotel Facilities')
                                    ->description('Group amenities as seen in mobile app categories.')
                                    ->schema([
                                        Forms\Components\Repeater::make('amenities')
                                            ->schema([
                                                Forms\Components\Select::make('category')
                                                    ->options([
                                                        'Food and Drink' => 'Food and Drink',
                                                        'Transportation' => 'Transportation',
                                                        'General' => 'General',
                                                        'Hotel Service' => 'Hotel Service',
                                                        'Business Facilities' => 'Business Facilities',
                                                        'Nearby Facilities' => 'Nearby Facilities',
                                                        'Kids' => 'Kids',
                                                        'Connectivity' => 'Connectivity',
                                                        'Public Facilities' => 'Public Facilities',
                                                    ])
                                                    ->placeholder('Select Category'),

                                                Forms\Components\TagsInput::make('items')
                                                    ->label('Facility Items')
                                                    ->placeholder('Add item (e.g. WiFi, Pool)'),
                                            ])
                                            ->columns(1)
                                            ->collapsible()
                                            ->cloneable()
                                            ->itemLabel(fn (array $state): ?string => $state['category'] ?? 'New Category'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }

    /**
     * Table schema for listing hotels.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Thumb')
                    ->circular()
                    ->size(40),

                Tables\Columns\TextColumn::make('name')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Hotel $record): string => $record->location),

                Tables\Columns\TextColumn::make('price')
                    ->money('usd')
                    ->label('Starting Price')
                    ->description('Based on first room type')
                    ->color(Color::Orange)
                    ->weight('black'),

                Tables\Columns\TextColumn::make('total_value')
                    ->label('Total Value')
                    ->money('usd')
                    ->getStateUsing(function (Hotel $record): float {
                        return collect($record->rooms)->sum(fn ($room) =>
                            (float) ($room['price'] ?? 0) * (int) ($room['count'] ?? 0)
                        );
                    })
                    ->color(Color::Green)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('rating')
                    ->numeric(decimalPlaces: 1)
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 4.5 => 'success',
                        $state >= 3.0 => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('is_best_today')
                    ->label('Deal')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->filters([])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Action::make('select_for_preview')
                        ->label('Launch Preview')
                        ->icon('heroicon-o-presentation-chart-line')
                        ->color('success')
                        ->action(function (Hotel $record) {
                            Hotel::where('is_currently_previewed', true)->update(['is_currently_previewed' => false]);
                            $record->update(['is_currently_previewed' => true]);

                            Notification::make()
                                ->title('Preview Synchronized')
                                ->body("{$record->name} is now live.")
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\DeleteAction::make(),
                ])->icon('heroicon-m-ellipsis-vertical'),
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
            'dashboard' => Pages\HotelDashboard::route('/analytics'),
        ];
    }
}
