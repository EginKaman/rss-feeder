<?php

declare(strict_types=1);

use App\Http\Controllers\DiscoverController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', static fn (Request $request) => $request->user())->middleware('auth:sanctum');

Route::post('/discover', DiscoverController::class)->name('discover');
