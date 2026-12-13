<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\DetailJadwalController;


// HALAMAN PELANGGAN
Route::get('/', [KatalogController::class, 'index']);

Route::get('/kegiatan/{id_kegiatan}', [DetailJadwalController::class, 'index'])
    ->name('kegiatan.detail');


// LOGIN ADMIN
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');


// HALAMAN ADMIN (WAJIB LOGIN)
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('kegiatan', KegiatanController::class)
        ->except(['show']);

});