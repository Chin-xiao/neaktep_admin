<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    /**
     * Set a custom view for the admin login page
     */
    protected static string $view = 'filament.pages.auth.login';

    /**
     * Override default simple layout with the base layout
     */
    protected static string $layout = 'filament-panels::components.layout.base';
}
