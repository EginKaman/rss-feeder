<?php

declare(strict_types=1);

use App\Services\Feeder\Discover;

test('it can extract feed URLs from HTML content', function (string $html): void {
    // Act
    $discover = new Discover($html);
    $urls = $discover->urls();

    // Assert
    expect($urls)->toHaveCount(1)
        ->and($urls->first()->title)->toBe('RSS Feed')
        ->and($urls->first()->href)->toBe('https://example.com/feed.xml')
        ->and($urls->first()->type)->toBe('application/rss+xml')
        ->and($urls->first()->icon)->toBe('https://example.com/favicon.ico');
})->with('html with rss');

test('it returns empty collection when no feeds are found', function (string $html): void {
    // Act
    $discover = new Discover($html);
    $urls = $discover->urls();

    // Assert
    expect($urls)->toBeEmpty();
})->with('html without rss');
