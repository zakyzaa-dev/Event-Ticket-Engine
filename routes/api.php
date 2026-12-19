<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserEventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('/login', 'login');
        Route::post('/register', 'register');
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', 'logout');
        });
    });

    Route::controller(EventController::class)->prefix('events')->group(function () {
        Route::get('/all', 'getAllEvents');
        Route::get('/search', 'search');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::controller(EventController::class)->prefix('events')->group(function () {
            Route::post('/{event:slug}/register', 'eventRegister');
            Route::post('/', 'createNewEvent');
            Route::delete('/{event:slug}', 'deleteEvents');
        });

        Route::controller(UserEventController::class)->prefix('me')->group(function () {
            Route::get('/created-events', 'createdEvents');
            Route::get('/registered-events', 'registeredEvents');
            Route::get('/stats', 'stats');
            Route::delete('/registered-events/{event:slug}', 'cancelRegistration');
        });
    });
});
