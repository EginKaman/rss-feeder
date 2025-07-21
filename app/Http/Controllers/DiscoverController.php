<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DiscoverRequest;
use App\Http\Resources\DiscoverResource;
use App\Services\Feeder\Contracts\Client;
use App\Services\Feeder\Contracts\ClientException;
use App\Services\Feeder\Data\HeadlessChromeClientConfig;
use App\Services\Feeder\Discover;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class DiscoverController extends Controller
{
    public function __invoke(DiscoverRequest $request): JsonResponse|DiscoverResource
    {
        try {
            $client = app()->makeWith(Client::class, ['config' => new HeadlessChromeClientConfig(Cache::get('browser.socket_uri'))]);
            $client->setReferer($request->url)
                ->get($request->url);

            $discover = new Discover($client->getBody());
        } catch (ClientException|BindingResolutionException $e) {
            return response()->json(['message' => $e->getMessage(), Response::HTTP_BAD_REQUEST]);
        }

        return new DiscoverResource($discover->discover($request->url)->urls()->first());
    }
}
