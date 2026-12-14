<?php

use App\Http\Controllers\AturanController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\KonsultasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DiagnosaController::class, 'index'])->name('diagnosa.index');
Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.form');
Route::post('/diagnosa', [DiagnosaController::class, 'store'])->name('diagnosa.store');
Route::get('/panduan', [DiagnosaController::class, 'guide'])->name('panduan.index');

Route::resource('konsultasi', KonsultasiController::class)->except(['create', 'store']);
Route::resource('gangguan', GangguanController::class)->except(['show']);
Route::resource('gejala', GejalaController::class)->except(['show']);
Route::post('aturan/recalculate', [AturanController::class, 'recalculate'])->name('aturan.recalculate');
Route::resource('aturan', AturanController::class)->except(['show']);
