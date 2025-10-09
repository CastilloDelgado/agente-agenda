<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Versioned API routes (v1). These use the 'api' middleware group.
| Update middleware to 'auth:sanctum' if token auth is enabled.
|
*/

Route::prefix('v1')->middleware(['api'])->group(function () {
    // Public: list services
    Route::get('services', [ServiceController::class, 'index']);

    // Public endpoint for creating an appointment (used by WhatsApp bot)
    Route::post('appointments', [AppointmentController::class, 'store']);
});