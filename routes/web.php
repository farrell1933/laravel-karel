<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', [SiswaController::class, 'index']);

Route::get('/tambah', [SiswaController::class, 'create']);
Route::post('/simpan', [SiswaController::class, 'store']);

Route::get('/edit/{id}', [SiswaController::class, 'edit']);
Route::put('/update/{id}', [SiswaController::class, 'update']);

Route::delete('/hapus/{id}', [SiswaController::class, 'destroy']);