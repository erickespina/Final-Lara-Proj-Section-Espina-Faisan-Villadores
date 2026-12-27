<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('events/{event}/duplicate', [EventController::class, 'duplicate'])->name('events.duplicate');
    Route::resource('events', EventController::class)
        ->middlewareFor('destroy', 'can:delete-records');
});
