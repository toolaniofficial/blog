<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriberController;

Route::middleware(['auth', 'role:subscriber'])->prefix('subscriber')->name('subscriber.')->group(function () {
    Route::get('/profile', [SubscriberController::class, 'profile'])->name('profile');
    Route::put('/profile', [SubscriberController::class, 'update'])->name('update');
    Route::post('/terminate', [SubscriberController::class, 'terminate'])->name('terminate');
});
