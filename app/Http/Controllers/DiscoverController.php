<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DiscoverRequest;
use App\Http\Resources\DiscoverResource;
use App\Services\Feeder\Contracts\Client;
use App\Services\Feeder\Contracts\ClientException;
use App\Services\Feeder\Discover;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class DiscoverController extends Controller
{
    public function __invoke(DiscoverRequest $request, Client $client): JsonResponse|DiscoverResource
    {
        try {
            $client->setReferer($request->url)
                ->withProxy()
                ->get($request->url);

            $discover = new Discover($client->getBody());
        } catch (ClientException $e) {
            return response()->json(['message' => $e->getMessage(), Response::HTTP_BAD_REQUEST]);
        }

        return new DiscoverResource($discover->discover($request->url)->urls()->first());
    }
}
