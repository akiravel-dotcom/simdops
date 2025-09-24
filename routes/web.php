<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KoperasiController; // Pastikan ini ada
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// "BUNGKUS" RUTE KOPERASI DENGAN MIDDLEWARE 'AUTH'
Route::middleware(['auth'])->group(function () {
    Route::resource('koperasi', KoperasiController::class);

    // Rute untuk profile pengguna (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';