<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('token')
    ->prefix('patient')
    ->group(function () {
        Route::get('/me', [PatientController::class, 'me']);

        Route::patch('/me/vitals', [
            PatientController::class,
            'updateVitals',
        ]);
    });

Route::middleware(['token', 'role:doctor'])
    ->prefix('doctor')
    ->group(function () {
        Route::get('/patients/{id}', [
            DoctorController::class,
            'showPatient',
        ]);

        Route::post('/patients/{id}/history', [
            DoctorController::class,
            'addHistory',
        ]);

        Route::patch('/patients/{id}/allergies', [
            DoctorController::class,
            'updateAllergies',
        ]);
    });