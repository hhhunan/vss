<?php

use App\Http\Controllers\VideoController;
use App\Http\Controllers\WatchController;
use App\Http\Controllers\VideoStreamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/watch/{video}', WatchController::class)->name('video.watch');

Route::get('/videos/create', [VideoController::class, 'create'])
    ->name('video.create');

Route::post('/videos', [VideoController::class, 'store'])
    ->name('video.store');

Route::middleware(['video.session', 'video.referer'])->group(function () {
    Route::get(
        '/video/{session}/playlist',
        [VideoStreamController::class, 'playlist']
    )->name('video.playlist');

    Route::get(
        '/video/{session}/{segment}',
        [VideoStreamController::class, 'segment']
    )->name('video.segment');
});
