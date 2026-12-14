<?php

use App\Http\Controllers\Api\PlaylistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('api.key')->get('/playlists', [PlaylistController::class, 'index'])
    ->name('api.playlists.index');
