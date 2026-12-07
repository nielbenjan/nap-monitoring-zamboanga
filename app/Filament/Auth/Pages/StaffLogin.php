<?php

namespace App\Filament\Auth\Pages;

use Filament\Auth\Pages\Login;
use Filament\Schemas\Components\Component;

class StaffLogin extends Login
{
    protected string $view = 'filament.auth.staff-login';

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->label('Email Address');
    }
}
