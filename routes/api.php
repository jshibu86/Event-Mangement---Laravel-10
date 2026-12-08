<?php

use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TwoFactorController;
use App\Http\Controllers\Api\V1\Site\ContactController as SiteContactController;
use App\Http\Controllers\Api\V1\Site\SiteController;

Route::prefix('v1')->name('api.v1.')->group(function () {

    // public
    Route::post('auth/token', [AuthTokenController::class, 'store'])->middleware('throttle:5,1');
    Route::post('auth/two-factor-challenge', [AuthTokenController::class, 'challenge'])->middleware('throttle:10,1');


    // token required
    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('two-factor')->group(function () {
            Route::post('enable', [TwoFactorController::class, 'enable']);
            Route::post('confirm', [TwoFactorController::class, 'confirm']);
            Route::post('recovery-codes', [TwoFactorController::class, 'regenerate']);
            Route::delete('/', [TwoFactorController::class, 'disable']);
        });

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

    // public website content (no login, read-only; there are no prices in it)
    Route::prefix('site')->name('site.')->group(function () {
        Route::middleware('throttle:120,1')->group(function () {
            Route::get('settings', [SiteController::class, 'settings'])->name('settings');
            Route::get('services', [SiteController::class, 'services'])->name('services');
            Route::get('reviews', [SiteController::class, 'reviews'])->name('reviews');
            Route::get('events', [SiteController::class, 'events'])->name('events');
            Route::get('events/{slug}', [SiteController::class, 'event'])->name('events.show');
        });

        Route::post('contact', [SiteContactController::class, 'store'])->middleware('throttle:5,1')->name('contact');
    });
});
