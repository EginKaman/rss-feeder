<?php

declare(strict_types=1);

namespace App\Services\Feeder\Contracts;

use Illuminate\Support\Collection;

interface Discover
{
    public function __construct(string $body);

    public function discover(string $url): self;

    public function getTitle(): string;

    public function getIconUrl(): string;

    /**
     * @return Collection<int, \App\Services\Feeder\Data\Discover>
     */
    public function urls(): Collection;
}
