<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index'])->name('form');
Route::post('/simpan', [MahasiswaController::class, 'simpanSession'])->name('simpan');
Route::get('/hasil', [MahasiswaController::class, 'tampilHasil'])->name('hasil');