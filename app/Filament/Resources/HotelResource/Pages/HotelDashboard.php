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
        $previewHotel = \App\Models\Hotel::where('is_currently_previewed', true)->first()
                            ?? \App\Models\Hotel::latest()->first();

        $hotelName = $previewHotel ? $previewHotel->name : 'New Update';

        // 1. Get all valid FCM tokens
        $tokens = \App\Models\User::whereNotNull('fcm_token')
                    ->where('fcm_token', '!=', '')
                    ->pluck('fcm_token')
                    ->toArray();

        if (empty($tokens)) {
            Notification::make()
                ->title('No devices registered')
                ->body('No users have logged into the app with a valid device yet.')
                ->warning()
                ->send();
            return;
        }

        try {
            // 2. Send via Firebase Multicast
            $messaging = app('firebase.messaging');
            $message = \Kreait\Firebase\Messaging\CloudMessage::new()
                ->withNotification(\Kreait\Firebase\Messaging\Notification::create(
                    'Hot Deal Alert! 🌟',
                    "Check out {$hotelName} on the app now!"
                ))
                ->withData([
                    'type' => 'hotel_alert',
                    'hotel_id' => $previewHotel ? (string)$previewHotel->id : ''
                ]);

            $report = $messaging->sendMulticast($message, $tokens);

            $successCount = $report->successes()->count();
            $failureCount = $report->failures()->count();

            Notification::make()
                ->title("Pushed to {$successCount} devices")
                ->body($failureCount > 0 ? "({$failureCount} failed)" : "The selected hotel has been synchronized with the mobile app.")
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Firebase Error')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
