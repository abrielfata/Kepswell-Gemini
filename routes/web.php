<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Host\UploadController;
use Illuminate\Support\Facades\Route;

// TEST GEMINI API
Route::get('/test-gemini', function() {
    $apiKey = env('GEMINI_API_KEY');
    return response()->json([
        'status' => 'Gemini API Key Check',
        'configured' => !empty($apiKey),
        'key_length' => strlen($apiKey ?? ''),
        'key_preview' => !empty($apiKey) ? substr($apiKey, 0, 15) . '...' : 'NOT SET',
        'message' => !empty($apiKey) ? '✅ API Key sudah terkonfigurasi' : '❌ API Key belum diisi di .env'
    ]);
});

// TEST GOOGLE SHEETS
Route::get('/test-sheets', function() {
    $serviceAccountPath = storage_path('app/google/service-account.json');
    $fileExists = file_exists($serviceAccountPath);
    $sheetId = env('GOOGLE_SHEET_ID');
    
    return response()->json([
        'status' => 'Google Sheets Configuration Check',
        'service_account_file_exists' => $fileExists,
        'service_account_path' => $serviceAccountPath,
        'sheet_id_configured' => !empty($sheetId),
        'sheet_id' => !empty($sheetId) ? $sheetId : 'NOT SET',
        'message' => ($fileExists && !empty($sheetId)) 
            ? '✅ Google Sheets sudah terkonfigurasi' 
            : '❌ Ada yang belum dikonfigurasi'
    ]);
});

// TEST TELEGRAM BOT
Route::get('/test-telegram', function() {
    $token = env('TELEGRAM_BOT_TOKEN');
    $username = env('TELEGRAM_BOT_USERNAME');
    
    return response()->json([
        'status' => 'Telegram Bot Configuration Check',
        'token_configured' => !empty($token),
        'token_length' => strlen($token ?? ''),
        'token_preview' => !empty($token) ? substr($token, 0, 15) . '...' : 'NOT SET',
        'bot_username' => $username ?? 'NOT SET',
        'message' => !empty($token) 
            ? '✅ Telegram Bot sudah terkonfigurasi' 
            : '❌ Token belum diisi di .env'
    ]);
});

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