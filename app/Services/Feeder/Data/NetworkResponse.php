<?php

declare(strict_types=1);

namespace App\Services\Feeder\Data;

use Spatie\LaravelData\Data;

class NetworkResponse extends Data
{
    public function __construct(
        public string $url,
        public int $status,
        public string $mimeType,
    ) {}
}
