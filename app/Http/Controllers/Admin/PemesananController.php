<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelPemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'nama_pelanggan' => 'nullable|string|max:100',
            'tanggal' => 'nullable|date',
        ]);

        $query = ModelPemesanan::with([
            'pelanggan',
            'jadwal.kegiatan',
            'pembayaran',
        ]);

        // Pencarian berdasarkan nama pelanggan
        if (!empty($filter['nama_pelanggan'])) {
            $query->whereHas('pelanggan', function ($q) use ($filter) {
                $q->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $filter['nama_pelanggan'] . '%'
                );
            });
        }

        // Pencarian berdasarkan tanggal jadwal kegiatan
        if (!empty($filter['tanggal'])) {
            $query->whereHas('jadwal', function ($q) use ($filter) {
                $q->where('tanggal', $filter['tanggal']);
            });
        }

        $pemesanan = $query
            ->orderByDesc('id_pemesanan')
            ->paginate(10)
            ->withQueryString();

        return view('Admin.pemesanan.index', compact('pemesanan'));
    }
}