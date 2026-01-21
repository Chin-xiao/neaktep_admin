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

    // --- ADD THESE LINES TO SHOW IN THE SIDEBAR ---
    protected static ?string $navigationLabel = 'Hotel Analytics'; // The name in the sidebar

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line'; // The icon in the sidebar

    protected static ?int $navigationSort = 2; // Positions it below the main Hotel list

    public function getTitle(): string
    {
        return 'Hotel Management Dashboard';
    }

    // Fetch real data for your custom Blade template
   public function getViewData(): array
{
    return [
        'totalHotels' => \App\Models\Hotel::count(),
        'popularCount' => \App\Models\Hotel::where('is_popular', true)->count(),
        'bestTodayCount' => \App\Models\Hotel::where('is_best_today', true)->count(),
        // IMPORTANT: This line finds the last hotel you added
        'latestHotel' => \App\Models\Hotel::latest()->first(),
    ];
}

    // Function triggered by the Blade button
    public function sendNotification()
    {
        // This triggers the Filament popup notification
        Notification::make()
            ->title('Campaign Launched!')
            ->body('Notification sent to all mobile users.')
            ->success()
            ->send();
    }
}
