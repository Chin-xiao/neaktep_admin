<?php

namespace App\Filament\Resources\HotelResource\Pages;

use App\Filament\Resources\HotelResource;
use App\Models\Hotel;
use Filament\Resources\Pages\Page;
use Filament\Notifications\Notification;

class HotelDashboard extends Page
{
    protected static string $resource = HotelResource::class;

    protected static string $view = 'filament.resources.hotel-resource.pages.hotel-dashboard';

    // --- SIDEBAR CONFIGURATION ---
    protected static ?string $navigationLabel = 'Hotel Analytics';

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?int $navigationSort = 2;

    public function getTitle(): string
    {
        return 'Hotel Management Dashboard';
    }

    /**
     * Fetch real-time data for your Blade template.
     * This is what updates every 5 seconds via wire:poll.
     */
    // app/Filament/Resources/HotelResource/Pages/HotelDashboard.php
protected function getViewData(): array
{
    return [
        'totalHotels' => \App\Models\Hotel::count(),
        'popularCount' => \App\Models\Hotel::where('is_popular', true)->count(),
        'bestTodayCount' => \App\Models\Hotel::where('is_best_today', true)->count(),
        'previewHotel' => \App\Models\Hotel::where('is_currently_previewed', true)->first()
                          ?? \App\Models\Hotel::latest()->first(),
    ];
}

    /**
     * Corrected notification method to prevent the BadMethodCallException.
     */
    public function sendNotification(): void
    {
        Notification::make()
            ->title('Update Pushed to Flutter App')
            ->body('The selected hotel has been synchronized with the mobile app.')
            ->success()
            ->send();
    }
}
