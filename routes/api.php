<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\PublicClinicController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public clinic data
    Route::get('/bootstrap', [PublicClinicController::class, 'bootstrap']);

    // Smart multi-branch appointment booking (rate-limited against spam)
    Route::get('/appointments/slots', [BookingController::class, 'availableSlots']);
    Route::post('/appointments', [BookingController::class, 'store'])->middleware('throttle:15,1');
    Route::get('/appointments/track/{code}', [BookingController::class, 'track'])->middleware('throttle:30,1');

    // Free online X-ray screening portal (rate-limited)
    Route::post('/consultations', [ConsultationController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/consultations/track/{code}', [ConsultationController::class, 'track'])->middleware('throttle:30,1');

    // Admin authentication (strict brute-force protection: max 5 attempts/min)
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

    // Protected Admin Dashboard endpoints
    Route::middleware('admin.auth')->prefix('admin')->group(function () {
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/overview', [AdminDashboardController::class, 'overview']);
        Route::patch('/appointments/{appointment}', [AdminDashboardController::class, 'updateAppointment']);
        Route::patch('/consultations/{consultation}', [AdminDashboardController::class, 'updateConsultation']);
        Route::post('/services', [AdminDashboardController::class, 'storeService']);
        Route::delete('/services/{service}', [AdminDashboardController::class, 'deleteService']);
        Route::post('/reviews', [AdminDashboardController::class, 'storeReview']);
        Route::delete('/reviews/{review}', [AdminDashboardController::class, 'deleteReview']);
    });
});
