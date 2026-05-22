<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CitoyenController;
use App\Http\Controllers\BesoinController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes pour les citoyens
    Route::resource('citoyens', CitoyenController::class)->only(['index', 'create', 'store']);

    // Routes pour les besoins
    Route::resource('besoins', BesoinController::class)->only(['index', 'create', 'store']);
    Route::patch('/besoins/{besoin}', [BesoinController::class, 'update'])->name('besoins.update');
});

require __DIR__.'/auth.php';
