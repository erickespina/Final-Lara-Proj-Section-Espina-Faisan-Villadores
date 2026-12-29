<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingRequestController;
use App\Http\Controllers\RequiredResourceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');

    Route::get('/booking-requests', [BookingRequestController::class, 'index'])->name('bookings.requests.index');
    Route::patch('/booking-requests/{bookingRequest}/review', [BookingRequestController::class, 'review'])->name('bookings.requests.review');

    Route::get('/required-resources', [RequiredResourceController::class, 'index'])->name('bookings.resources.index');
    Route::get('/bookings/{booking}/resources', [RequiredResourceController::class, 'manage'])->name('bookings.resources.manage');
    Route::post('/bookings/{booking}/resources', [RequiredResourceController::class, 'store'])->name('bookings.resources.store');
    Route::put('/bookings/{booking}/resources/{requiredResource}', [RequiredResourceController::class, 'update'])->name('bookings.resources.update');
    Route::patch('/required-resources/{requiredResource}/cancel', [RequiredResourceController::class, 'cancel'])->name('bookings.resources.cancel');
    Route::patch('/required-resources/{requiredResource}/review', [RequiredResourceController::class, 'review'])->name('bookings.resources.review');
});
