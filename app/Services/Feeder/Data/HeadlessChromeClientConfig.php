<?php

declare(strict_types=1);

namespace App\Services\Feeder\Data;

use App\Services\Feeder\Contracts\Config;
use Spatie\LaravelData\Data;

class HeadlessChromeClientConfig extends Data implements Config
{
    public function __construct(
        public string $webSocketUri,
    ) {}
}
