<?php

use App\Http\Controllers\GuruController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::get('/home', [IndexController::class, 'home']);

Route::post('/login_admin', [IndexController::class, 'loginAdmin']);
Route::post('/login_guru', [IndexController::class, 'loginGuru']);
Route::post('/login_siswa', [IndexController::class, 'loginSiswa']);
Route::get('/logout', [IndexController::class, 'logout']);

Route::get('/guru', [GuruController::class, 'index']);
Route::get('/guru/create', [GuruController::class, 'create']);
Route::post('/guru/store', [GuruController::class, 'store'])->name('guru.store');
Route::delete('/guru/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');
Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');

Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/create', [SiswaController::class, 'create']);
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
