<?php

declare(strict_types=1);

use App\Services\Feeder\Clients\HeadlessChromeClient;
use App\Services\Feeder\Clients\HttpClient;

return [
    'proxy'   => 'socks5h://anon:anon@host.docker.internal:1080',
    'client'  => HeadlessChromeClient::class,
    'clients' => [
        HeadlessChromeClient::class => [
            'headless'     => false,
            'noSandbox'    => false,
            'enableImages' => true,
            'windowSize'   => [1920, 1080],
            'userDataDir'  => storage_path('app/private/chrome'),
            'userAgent'    => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36',
            'headers'      => [
                'DNT' => '1',
            ],
            'excludedSwitches' => [
                'enable-automation',
            ],
        ],
        HttpClient::class => [
            'headers' => [
                'Sec-Ch-Ua'                 => '"Google Chrome";v="125", "Chromium";v="125", "Not.A/Brand";v="24"',
                'Sec-Ch-Ua-Mobile'          => '?0',
                'Sec-Ch-Ua-Platform'        => '"Windows"',
                'Upgrade-Insecure-Requests' => '1',
                'User-Agent'                => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
                'Accept'                    => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                'Sec-Fetch-Site'            => 'none',
                'Sec-Fetch-Mode'            => 'navigate',
                'Sec-Fetch-User'            => '?1',
                'Sec-Fetch-Dest'            => 'document',
                'Accept-Encoding'           => 'gzip, deflate, br, zstd',
                'Accept-Language'           => 'en-US,en;q=0.7',
                'Cache-Control'             => 'no-cache',
                'Priority'                  => 'u=0, i',
                'Sec-Gpc'                   => '1',
            ],
        ],
    ],
];
