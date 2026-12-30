<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailJadwalController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Pelanggan\RiwayatPemesananController;

use App\Models\ModelPemesanan;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;

use App\Http\Controllers\Pelanggan\GoogleAuthController;
use Illuminate\Support\Facades\Auth;


// ==================================================
// HALAMAN PELANGGAN
// ==================================================

// Halaman katalog wisata
Route::get('/', [KatalogController::class, 'index'])
    ->name('katalog.index');

// Detail kegiatan dan jadwal wisata
Route::get('/kegiatan/{id_kegiatan}', [DetailJadwalController::class, 'index'])
    ->name('kegiatan.detail');

 // FAQ Pelanggan
        Route::get('/faq', [FaqController::class, 'index'])
        ->name('faq.index');


// ==================================================
// LOGIN GOOGLE PELANGGAN
// ==================================================

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

Route::post('/pelanggan/logout', [GoogleAuthController::class, 'logout'])
    ->name('pelanggan.logout');


// ==================================================
// LOGIN PELANGGAN
// ==================================================

Route::get('/login', [PemesananController::class, 'login'])
    ->name('login');


// ==================================================
// PEMESANAN PELANGGAN
// ==================================================

// Menampilkan formulir pemesanan
Route::get('/pemesanan/{id_jadwal}', [PemesananController::class, 'create'])
    ->middleware('auth')
    ->name('pemesanan.create');

// Memproses dan menyimpan pemesanan
Route::post('/pemesanan/{id_jadwal}', [PemesananController::class, 'store'])
    ->middleware('auth')
    ->name('pemesanan.store');

// Memeriksa status pembayaran terbaru
Route::get('/pemesanan/{id_pemesanan}/status', function ($id_pemesanan) {
    $pemesanan = ModelPemesanan::with('pelanggan')->findOrFail($id_pemesanan);

    /** @var \App\Models\Pelanggan|\App\Models\User|null $user */
    $user = Auth::user();

    abort_unless($pemesanan->pelanggan?->email === $user?->email, 403);

    return response()->json(['status' => $pemesanan->status_pemesanan]);
})->middleware('auth')->name('pemesanan.status');

// Riwayat Pemesanan Pelanggan
Route::get('/riwayat-pemesanan', [RiwayatPemesananController::class, 'index'])
    ->middleware('auth')
    ->name('riwayat.index');


// ==================================================
// WEBHOOK MIDTRANS
// ==================================================

Route::post('/midtrans/notification', [
    MidtransNotificationController::class,
    'handle'
])->name('midtrans.notification');


// ==================================================
// LOGIN ADMIN
// ==================================================

// Menampilkan halaman login admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

// Memproses login admin
Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.process');


// ==================================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==================================================

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Logout admin
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // Pengelolaan katalog wisata
        Route::resource('kegiatan', KegiatanController::class)
            ->except(['show']);

        // Pengelolaan jadwal dan kuota wisata
        Route::resource('jadwal', JadwalController::class)
            ->except(['show']);

        
        // Pemantauan data pemesanan
        Route::get('/pemesanan', [AdminPemesananController::class, 'index'])
            ->name('pemesanan.index');

        // Ekspor laporan pemesanan PDF
        Route::get('/pemesanan/export-pdf', [
            AdminPemesananController::class,
            'exportPdf'
        ])->name('pemesanan.exportPdf');

        
        // Pengelolaan FAQ
        Route::resource('faq', AdminFaqController::class)->except(['show']);

       
    });

