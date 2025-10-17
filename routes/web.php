<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/testimoni', [PageController::class, 'testi'])->name('testi');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
