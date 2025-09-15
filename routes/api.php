<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;

Route::get('ping', fn () => ['pong' => now()->toISOString()]);

Route::apiResource('posts', PostController::class);