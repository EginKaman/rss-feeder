<?php

declare(strict_types=1);

namespace App\Services\Feeder\Clients;

use App\Services\Feeder\Contracts\Client as ClientContract;
use App\Services\Feeder\Contracts\Config;
use GuzzleHttp\Cookie\CookieJar;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class HttpClient implements ClientContract
{
    public Response|PromiseInterface $response;
    protected Factory|PendingRequest $client;

    public function __construct(protected Config $config)
    {
        $this->client = Http::withHeaders(config('feeder.headers', []))
            ->withOptions([
                'allow_redirects' => [
                    'max'             => 5,
                    'strict'          => false,
                    'referer'         => false,
                    'protocols'       => ['http', 'https'],
                    'track_redirects' => false,
                ],
            ]);
    }

    public function setReferer(string $referer): self
    {
        $this->client->withHeaders(['Referer' => $referer]);

        return $this;
    }

    public function setCookies(array $cookies): self
    {
        $this->client->withOptions([
            'cookies' => new CookieJar(false, $cookies),
        ]);

        return $this;
    }

    public function withProxy(): self
    {
        $this->client->withOptions([
            'proxy' => config('feeder.proxy'),
        ]);

        return $this;
    }

    public function getBody(): string
    {
        return $this->response->body();
    }

    /**
     * @throws ConnectionException
     */
    public function get(string $url): self
    {
        $this->response = $this->client->get($url);

        return $this;
    }

    public function getContentType(): string
    {
        return Arr::first($this->response->getHeader('Content-Type'));
    }

    public function getStatus(): int
    {
        return $this->response->status();
    }
}
