<?php

use App\Http\Controllers\EventController;
use App\Http\Middleware\VerifyBearerToken;
use Illuminate\Support\Facades\Route;

Route::middleware(VerifyBearerToken::class)->group(function () {
    Route::post('/events', [EventController::class, 'store']);
    Route::get('/stats/today', [EventController::class, 'todayStats']);
});
