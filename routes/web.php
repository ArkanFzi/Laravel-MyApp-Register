<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

// Halaman form register
Route::get('/', [RegisterController::class, 'index'])->name('register.index');

// Proses simpan data register
Route::post('/', [RegisterController::class, 'store'])->name('register.store');
