<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Feeder\Contracts\Client as ClientContract;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class FeederServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClientContract::class, fn (Application $application) => new $application['config']['feeder.client']());
    }

    public function boot(): void {}
}
