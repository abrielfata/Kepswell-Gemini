<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Host\UploadController;
use Illuminate\Support\Facades\Route;

// Halaman utama (redirect ke login jika belum login)
Route::get('/', function () {
    return auth()->check() 
        ? redirect()->route(auth()->user()->role === 'MANAGER' ? 'manager.dashboard' : 'host.upload')
        : redirect()->route('login');
});

// Route default Laravel Breeze (dashboard fallback)
Route::get('/dashboard', function () {
    return auth()->user()->role === 'MANAGER' 
        ? redirect()->route('manager.dashboard') 
        : redirect()->route('host.upload');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// MANAGER ROUTES (hanya bisa diakses oleh role MANAGER)
Route::middleware(['auth', 'role:MANAGER'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// HOST ROUTES (hanya bisa diakses oleh role HOST)
Route::middleware(['auth', 'role:HOST'])->prefix('host')->name('host.')->group(function () {
    Route::get('/upload', [UploadController::class, 'index'])->name('upload');
    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
});

require __DIR__.'/auth.php';