<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// ✅ IMPORT your custom dashboard and widgets
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\StatsOverview;

class A26566PanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('a26566')
            ->path('admin')
            ->brandName('Neaktep')
            ->login(\App\Filament\Pages\Auth\Login::class)

            // --- GLOBAL DESIGN SYSTEM UPGRADE ---
            ->colors([
                'primary' => Color::Blue, // Matches your orange branding
                'gray' => Color::Slate,    // Professional cool-gray for dark mode
            ])
            ->font('Inter')               // Clean, modern typography
            ->sidebarCollapsibleOnDesktop() // Professional collapsible menu
            ->maxContentWidth('full')      // Removes empty side space
            ->databaseNotifications()      // Enables the bell icon in the top bar
            // ------------------------------------

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // ✅ FIXED: Use your custom Dashboard class instead of the default Filament one
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                // ✅ ADDED: Register your custom stats widget here to make it visible
                StatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
