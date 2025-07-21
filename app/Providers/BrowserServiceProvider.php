<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Browsers\BrowserContract;
use App\Services\Browsers\Chrome\HeadlessChrome;
use Illuminate\Support\ServiceProvider;

class BrowserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BrowserContract::class, HeadlessChrome::class);
    }

    public function boot(): void {}
}
