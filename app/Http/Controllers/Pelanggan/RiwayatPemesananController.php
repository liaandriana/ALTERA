<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\ModelPelanggan;
use Illuminate\Support\Facades\Auth;

class RiwayatPemesananController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cari data pelanggan berdasarkan email akun Google
        $pelanggan = ModelPelanggan::where('email', $user->email)
            ->first();

        // Jika data pelanggan belum ada
        if (!$pelanggan) {
            $riwayatPemesanan = collect();

            return view(
                'pelanggan.riwayat-pemesanan',
                compact('riwayatPemesanan')
            );
        }

        // Ambil riwayat pemesanan milik pelanggan
        $riwayatPemesanan = $pelanggan->pemesanan()
            ->with([
                'jadwal.kegiatan',
                'pembayaran',
            ])
            ->orderBy('id_pemesanan', 'desc')
            ->get();

        return view(
            'pelanggan.riwayat-pemesanan',
            compact('riwayatPemesanan')
        );
    }
}