<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

Route::get('/', [BiodataController::class, 'index'])->name('biodata.form');

Route::post('/simpan', [BiodataController::class, 'store'])->name('biodata.store');

Route::get('/hasil', [BiodataController::class, 'hasil'])->name('biodata.hasil');
