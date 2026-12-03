<?php

use Illuminate\Support\Facades\Route;

Route::view('/events', 'modules.events.index')
    ->middleware('auth')
    ->name('events.index');
