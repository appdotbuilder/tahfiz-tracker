<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MemorizationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Students management
    Route::resource('students', StudentController::class);
    
    // Memorizations management
    Route::resource('memorizations', MemorizationController::class);
    
    // API endpoints for dynamic data
    Route::get('/api/surahs/{juz}', function ($juz) {
        return \App\Models\Surah::byJuz($juz)
            ->select('id', 'number', 'name_latin', 'name_arabic', 'total_verses')
            ->orderBy('number')
            ->get();
    })->name('api.surahs.by-juz');
    
    Route::get('/api/surah/{surah}', function (\App\Models\Surah $surah) {
        return $surah->only(['id', 'number', 'name_latin', 'name_arabic', 'total_verses', 'juz_start', 'juz_end']);
    })->name('api.surah.detail');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';