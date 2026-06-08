<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\LandingController;

// PUBLIC ROUTES
Route::get('/pharma-stok', [LandingController::class, 'index'])->name('landing');

// Auth
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// PROTECTED ROUTES

// Pending
Route::get('/pending', [DashboardController::class, 'pending'])
    ->middleware(['auth', 'role:Pending'])
    ->name('pending');

// Kasir Dashboard
Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])
    ->middleware(['auth', 'role:Kasir'])
    ->name('kasir.dashboard');

// Super Admin Dashboard (placeholder)
Route::get('/super-admin/dashboard', function () {
    return view('super_admin_dashboard');
})->middleware(['auth', 'role:Super Admin'])->name('super_admin.dashboard');

// Dashboard umum (Admin, Manager Gudang, Apoteker)
Route::middleware(['auth', 'role:Admin,Manager Gudang,Apoteker'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Stok Obat / Medicines
    Route::resource('medicines', MedicineController::class);
});