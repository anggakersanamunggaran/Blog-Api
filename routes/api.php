<?php

use App\UI\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
Route::post('posts/{id}/publish', [PostController::class, 'publish']);