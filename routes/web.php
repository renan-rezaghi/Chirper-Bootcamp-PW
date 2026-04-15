<?php

use App\Http\Controllers\ChirpController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ChirpController::class, 'index'])->name('dashboard');
    Route::resource('chirps', ChirpController::class)->except(['show']);
    Route::post('/chirps/{chirp}/like', [LikeController::class, 'store'])->name('chirps.like');
    Route::delete('/chirps/{chirp}/like', [LikeController::class, 'destroy'])->name('chirps.unlike');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('perfil');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('perfil.update');
    Route::get('/sobre', function () {
        return view('sobre');
    })->name('sobre');
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';