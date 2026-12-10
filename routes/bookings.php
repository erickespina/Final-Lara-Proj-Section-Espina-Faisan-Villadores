<?php

use Illuminate\Support\Facades\Route;

Route::view('/bookings', 'modules.bookings.index')
    ->middleware('auth')
    ->name('bookings.index');
