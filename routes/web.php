<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('kategori', KategoriController::class);
    Route::get('/aspirasi/{id}/feedback', [AspirasiController::class, 'feedback'])->name('aspirasi.feedback');
    Route::put('/aspirasi/{id}/feedback', [AspirasiController::class, 'updateFeedback'])->name('aspirasi.updateFeedback');
});

Route::middleware('auth', 'role:user')->group(function () {
    Route::resource('aspirasi', AspirasiController::class);
});

require __DIR__.'/auth.php';
