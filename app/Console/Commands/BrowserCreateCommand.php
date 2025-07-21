<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Browsers\BrowserContract;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

use function Laravel\Prompts\info;

class BrowserCreateCommand extends Command
{
    protected $signature = 'browser:create';

    protected $description = 'Create a new Browser instance';
    private bool $shouldKeepRunning = true;

    public function handle(BrowserContract $browserFactory): void
    {
        $browserInstance = $browserFactory
            ->setOptions(config('browser.chrome'))
            ->create();

        Cache::rememberForever('browser.socket_uri', static fn (): string => $browserInstance->getSocketUri());

        info('Browser has been created with Socket URI: '.$browserInstance->getSocketUri());

        $this->trap(fn (): array => [SIGTERM, SIGINT, SIGHUP, SIGUSR1, SIGUSR2, SIGQUIT], function ($signal) use ($browserInstance): void {
            $this->shouldKeepRunning = false;

            Cache::forget('browser.socket_uri');

            $browserInstance->close();

            $this->info('Browser has been closed');

            exit;
        });

        while ($this->shouldKeepRunning) {
            sleep(1);
        }
    }
}
