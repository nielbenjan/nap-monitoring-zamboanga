<?php

namespace App\Filament\PublicPages;

use App\Services\NumericCaptcha;
use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;

class PublicHome extends Page
{
    protected static ?string $title = '';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.public-home';

    public ?string $captchaPrompt = null;

    public function mount(NumericCaptcha $captcha): void
    {
        $this->captchaPrompt = $captcha->issue(request());
    }

    public static function getRoutePath(Panel $panel): string
    {
        return '/';
    }

    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    protected function getViewData(): array
    {
        return ['captchaPrompt' => $this->captchaPrompt];
    }

    public static function canAccess(): bool
    {
        return true;
    }
}
