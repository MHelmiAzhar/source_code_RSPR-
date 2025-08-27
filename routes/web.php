<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\StaffController;

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Admin Routes
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

// Doctor Routes
Route::middleware(['auth', 'isDoctor'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'index'])->name('doctor.dashboard');
});

// Staff Routes
Route::middleware(['auth', 'isStaff'])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
});

// Patient Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('patients', PatientController::class);
});

// Prescription Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('prescriptions', PrescriptionController::class);
});

// Cashier Routes
Route::middleware(['auth', 'isCashier'])->group(function () {
    Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');
});