
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\KegiatanController;


// HALAMAN PELANGGAN
Route::get('/', [KatalogController::class, 'index']);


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

Route::post('/logout', [AuthController::class, 'logout'])
->name('logout');

});

