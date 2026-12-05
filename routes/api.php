<?php

use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {

    // public
    Route::post('auth/token', [AuthTokenController::class, 'store'])->middleware('throttle:5,1');

    // token required
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthTokenController::class, 'show']);
        Route::delete('auth/token', [AuthTokenController::class, 'destroy']);

        Route::get('catalog', [EventController::class, 'catalog']);

        Route::apiResource('events', EventController::class)->only(['index', 'store', 'show']);
        Route::post('events/{event}/verify', [EventController::class, 'verify']);
        Route::put('events/{event}/budget', [EventController::class, 'saveBudget']);
        Route::post('events/{event}/expenses', [EventController::class, 'addExpense']);
        Route::post('events/{event}/ratings', [EventController::class, 'rate']);

        Route::scopeBindings()->group(function () {
            Route::post('events/{event}/agenda', [EventController::class, 'addAgenda']);
            Route::put('events/{event}/agenda/{agendaItem}', [EventController::class, 'updateAgenda']);
            Route::delete('events/{event}/agenda/{agendaItem}', [EventController::class, 'removeAgenda']);
        });
    });
});