<?php

declare(strict_types=1);

use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

test('the endpoint returns a validation error', function (): void {
    /** @var TestCase $this */
    $response = $this->postJson('/api/discover', [
        'url' => 'abracadabra',
    ]);

    $response->assertJsonValidationErrorFor('url');
});

test('the endpoint returns a successful response', function (): void {
    /** @var TestCase $this */
    $response = $this->postJson('/api/discover', [
        'url' => 'https://www.example.com/feed.xml',
    ]);

    $response->assertOk();
});

test('the endpoint returns a successful response with valid data', function (): void {
    /** @var TestCase $this */
    $response = $this->postJson('/api/discover', [
        'url' => 'https://laravel-news.com/',
    ]);

    $response
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json): AssertableJson => $json->hasAll(['data.title', 'data.icon', 'data.type', 'data.href'])
                ->where('data.title', 'Laravel News » Feed')
                ->where('data.icon', '/apple-touch-icon.png')
                ->where('data.type', 'application/rss+xml')
                ->where('data.href', 'https://feed.laravel-news.com/')
        );
});
