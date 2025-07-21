<?php

declare(strict_types=1);

namespace App\Services\Feeder\Contracts;

use App\Services\Feeder\Exceptions\ClientCreateException;
use App\Services\Feeder\Exceptions\ClientParameterException;
use App\Services\Feeder\Exceptions\ResponseException;
use App\Services\Feeder\Exceptions\ResponseValueException;

interface Client
{
    /**
     * @throws ClientCreateException
     */
    public function __construct(Config $config);

    /**
     * @throws ClientParameterException
     */
    public function setReferer(string $referer): self;

    /**
     * @throws ClientParameterException
     */
    public function setCookies(array $cookies): self;

    /**
     * @throws ClientParameterException
     */
    public function withProxy(): self;

    /**
     * @throws ResponseException
     */
    public function get(string $url): self;

    /**
     * @throws ResponseValueException
     */
    public function getBody(): string;

    /**
     * @throws ResponseValueException
     */
    public function getContentType(): string;

    /**
     * @throws ResponseValueException
     */
    public function getStatus(): int;
}
