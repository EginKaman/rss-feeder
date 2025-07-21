<?php

declare(strict_types=1);

namespace App\Services\Browsers;

interface BrowserContract
{
    public function setOptions(array $options): self;

    public function setProxy(string $proxy): self;

    public function create(): self;

    public function getSocketUri(): string;

    public function close(): void;
}
