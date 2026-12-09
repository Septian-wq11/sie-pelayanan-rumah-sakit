<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Halaman Utama Dashboard Eksekutif (dapat diakses oleh executive dan pratinjau oleh admin)
Route::middleware(['auth', 'role:executive,admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard-data', [DashboardController::class, 'apiData'])->name('api.dashboard-data');
});

// Halaman Panel Manajemen Data Admin (khusus role admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Tab 1: ETL CSV Import & Sinkronisasi Seeder
    Route::post('/etl/import', [AdminController::class, 'importCsv'])->name('etl.import');
    Route::post('/etl/sync-seeder', [AdminController::class, 'syncSeeder'])->name('etl.sync-seeder');

    // Tab 2: Full CRUD Kamus Diagnosis DRG
    Route::post('/diagnosis', [AdminController::class, 'storeDiagnosis'])->name('diagnosis.store');
    Route::put('/diagnosis/{kode_drg}', [AdminController::class, 'updateDiagnosis'])->name('diagnosis.update');
    Route::delete('/diagnosis/{kode_drg}', [AdminController::class, 'destroyDiagnosis'])->name('diagnosis.destroy');

    // Tab 3: Full CRUD Master Rumah Sakit
    Route::post('/hospitals', [AdminController::class, 'storeHospital'])->name('hospitals.store');
    Route::put('/hospitals/{provider_id}', [AdminController::class, 'updateHospital'])->name('hospitals.update');
    Route::delete('/hospitals/{provider_id}', [AdminController::class, 'destroyHospital'])->name('hospitals.destroy');

    // Tab 4: Full CRUD Pengguna Sistem
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
