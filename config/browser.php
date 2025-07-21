<?php

declare(strict_types=1);

return [
    'chrome' => [
        'headless'        => true,
        'connectionDelay' => 0.8,            // add 0.8 second of delay between each instruction sent to Chrome,
        'debugLogger'     => 'php://stdout', // will enable verbose mode
        'noSandbox'       => true,
        'enableImages'    => true,
        'windowSize'      => [1920, 1080],
        'userDataDir'     => storage_path('app/private/chrome'),
        'userAgent'       => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36',
        'headers'         => [
            'DNT' => '1',
        ],
        'excludedSwitches' => [
            'enable-automation',
        ],
    ],
];
