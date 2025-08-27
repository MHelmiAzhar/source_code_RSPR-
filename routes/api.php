<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\StaffController;

Route::middleware('api')->group(function () {
    Route::post('register', [RegisterController::class, 'register']);
    Route::post('login', [LoginController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::apiResource('patients', PatientController::class);
        Route::apiResource('prescriptions', PrescriptionController::class);
        Route::apiResource('payments', CashierController::class);

        Route::middleware('isAdmin')->group(function () {
            Route::get('admin/users', [AdminController::class, 'index']);
        });

        Route::middleware('isDoctor')->group(function () {
            Route::get('doctor/patients', [DoctorController::class, 'index']);
        });

        Route::middleware('isStaff')->group(function () {
            Route::post('staff/registrations', [StaffController::class, 'store']);
        });
    });
});