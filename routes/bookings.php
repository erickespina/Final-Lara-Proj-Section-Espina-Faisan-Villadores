<?php

use Illuminate\Support\Facades\Route;

Route::view('/bookings', 'modules.bookings.index')
    ->middleware('auth')
    ->name('bookings.index');

// Keep the Member 2 Events route names and HTTP methods callable in Member 1's
// standalone copy. The full EventController is supplied by Member 2's module;
// until then, requests land on the existing Bookings & Attendance placeholder.
Route::middleware('auth')->group(function () {
    Route::get('/events', fn () => redirect()->route('bookings.index'))->name('events.index');
    Route::get('/events/create', fn () => redirect()->route('bookings.index'))->name('events.create');
    Route::post('/events', fn () => redirect()->route('bookings.index'))->name('events.store');
    Route::get('/events/{event}', fn () => redirect()->route('bookings.index'))->name('events.show');
    Route::get('/events/{event}/edit', fn () => redirect()->route('bookings.index'))->name('events.edit');
    Route::match(['PUT', 'PATCH'], '/events/{event}', fn () => redirect()->route('bookings.index'))->name('events.update');
    Route::delete('/events/{event}', fn () => redirect()->route('bookings.index'))->name('events.destroy');
    Route::get('/events/{event}/duplicate', fn () => redirect()->route('bookings.index'))->name('events.duplicate');
});
