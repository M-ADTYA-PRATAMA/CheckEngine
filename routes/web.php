<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiwayatAnalisisController;

Route::post('/riwayat-analisis', [RiwayatAnalisisController::class, 'store'])->name('riwayat.store');
Route::get('/', function () {return view('beranda');});
