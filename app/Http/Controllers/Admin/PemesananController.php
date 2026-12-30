<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelPemesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter
        $filter = $request->validate([
            'nama_pelanggan' => 'nullable|string|max:100',
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
        ]);

        // Query data pemesanan
        $query = ModelPemesanan::with([
            'pelanggan',
            'jadwal.kegiatan',
            'pembayaran',
        ]);

        // Filter nama pelanggan
        if (!empty($filter['nama_pelanggan'])) {
            $query->whereHas('pelanggan', function ($q) use ($filter) {
                $q->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $filter['nama_pelanggan'] . '%'
                );
            });
        }

        // Filter rentang tanggal kegiatan
        if (!empty($filter['tanggal_awal'])) {
            $query->whereHas('jadwal', function ($q) use ($filter) {
                $q->whereDate('tanggal', '>=', $filter['tanggal_awal']);

                if (!empty($filter['tanggal_akhir'])) {
                    $q->whereDate('tanggal', '<=', $filter['tanggal_akhir']);
                }
            });
        } elseif (!empty($filter['tanggal_akhir'])) {
            $query->whereHas('jadwal', function ($q) use ($filter) {
                $q->whereDate('tanggal', '<=', $filter['tanggal_akhir']);
            });
        }

        // Ambil data dengan pagination
        $pemesanan = $query
            ->orderByDesc('id_pemesanan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemesanan.index', compact('pemesanan'));
    }

    public function exportPdf(Request $request)
    {
        // Validasi filter laporan
        $filter = $request->validate([
            'nama_pelanggan' => 'nullable|string|max:100',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required' => 'Tanggal awal dan tanggal akhir wajib diisi.',
            'tanggal_akhir.required' => 'Tanggal awal dan tanggal akhir wajib diisi.',
            'tanggal_awal.date' => 'Tanggal awal harus berupa tanggal yang valid.',
            'tanggal_akhir.date' => 'Tanggal akhir harus berupa tanggal yang valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal awal tidak boleh melebihi tanggal akhir.',
        ]);

        // Query data pemesanan
        $query = ModelPemesanan::with([
            'pelanggan',
            'jadwal.kegiatan',
            'pembayaran',
        ]);

        // Filter nama pelanggan
        if (!empty($filter['nama_pelanggan'])) {
            $query->whereHas('pelanggan', function ($q) use ($filter) {
                $q->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $filter['nama_pelanggan'] . '%'
                );
            });
        }

        // Filter rentang tanggal kegiatan
        $query->whereHas('jadwal', function ($q) use ($filter) {
            $q->whereDate(
                'tanggal',
                '>=',
                $filter['tanggal_awal']
            );

            $q->whereDate(
                'tanggal',
                '<=',
                $filter['tanggal_akhir']
            );
        });

        // Ambil seluruh data tanpa pagination
        $pemesanan = $query
            ->orderByDesc('id_pemesanan')
            ->get();

        // Membuat PDF
        $pdf = Pdf::loadView(
            'admin.pemesanan.laporan',
            compact('pemesanan', 'filter')
        );

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pemesanan.pdf');
    }
}
