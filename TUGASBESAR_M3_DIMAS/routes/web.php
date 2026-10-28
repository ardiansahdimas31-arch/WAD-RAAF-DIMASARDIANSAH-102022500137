<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;


Route::get('/', [LapanganController::class, 'index']);
Route::get('/indoor', [LapanganController::class, 'indoor']);
Route::get('/outdoor', [LapanganController::class, 'outdoor']);
Route::post('/tambah', [LapanganController::class, 'store']);
Route::get('/edit/{id}', [LapanganController::class, 'edit']);
Route::post('/update/{id}', [LapanganController::class, 'update']);
Route::get('/hapus/{id}', [LapanganController::class, 'destroy']);