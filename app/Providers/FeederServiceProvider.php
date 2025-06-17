<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Feeder\Clients\HttpClient;
use App\Services\Feeder\Contracts\Client as ClientContract;
use Illuminate\Support\ServiceProvider;

class FeederServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClientContract::class, config('feeder.client', HttpClient::class));
    }

    public function boot(): void {}
}
