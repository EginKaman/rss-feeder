<?php

declare(strict_types=1);

namespace App\Services\Feeder\Data;

use Spatie\LaravelData\Data;

class Discover extends Data
{
    public function __construct(public string $title, public string $icon, public string $type, public string $href) {}
}
