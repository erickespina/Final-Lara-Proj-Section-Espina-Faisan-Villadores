<?php

use Illuminate\Support\Facades\Route;

Route::view('/members', 'modules.members.index')
    ->middleware('auth')
    ->name('members.index');
