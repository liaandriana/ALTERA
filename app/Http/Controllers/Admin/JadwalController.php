<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelJadwal;
use App\Models\ModelKegiatan;
use Illuminate\Http\Request;
use App\Models\ModelPemesanan;

class JadwalController extends Controller
{
    // Menampilkan daftar jadwal dan kuota
    public function index()
    {
        $jadwal = ModelJadwal::with('kegiatan')
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get();

        return view('admin.jadwal.index', compact('jadwal'));
    }

    // Menampilkan formulir tambah jadwal
    public function create()
    {
        $kegiatan = ModelKegiatan::where('status_kegiatan', 'aktif')
            ->orderBy('nama_kegiatan', 'asc')
            ->get();

        return view('admin.jadwal.create', compact('kegiatan'));
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kegiatan' => 'required|exists:kegiatan,id_kegiatan',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i',
            'kuota' => 'required|integer|min:1|max:100',
        ], [
            'id_kegiatan.required' => 'Kegiatan wisata wajib dipilih.',
            'id_kegiatan.exists' => 'Kegiatan wisata tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam.required' => 'Jam kegiatan wajib diisi.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
            'kuota.max' => 'Kuota maksimal 100 peserta.',
        ]);

        ModelJadwal::create($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // Menampilkan formulir edit jadwal
    public function edit(int $id)
    {
        $jadwal = ModelJadwal::findOrFail($id);

        $kegiatan = ModelKegiatan::where('status_kegiatan', 'aktif')
            ->orderBy('nama_kegiatan', 'asc')
            ->get();

        return view('admin.jadwal.edit', compact(
            'jadwal',
            'kegiatan'
        ));
    }

    // Memperbarui jadwal dan kuota
    public function update(Request $request, int $id)
    {
        $jadwal = ModelJadwal::findOrFail($id);

        $validated = $request->validate([
            'id_kegiatan' => 'required|exists:kegiatan,id_kegiatan',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i',
            'kuota' => 'required|integer|min:1|max:100',
        ], [
            'id_kegiatan.required' => 'Kegiatan wisata wajib dipilih.',
            'id_kegiatan.exists' => 'Kegiatan wisata tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam.required' => 'Jam kegiatan wajib diisi.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
            'kuota.max' => 'Kuota maksimal 100 peserta.',
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    // Menghapus jadwal
// Menghapus jadwal
public function destroy(int $id)
{
    $jadwal = ModelJadwal::findOrFail($id);

    // Mengecek apakah jadwal sudah memiliki pemesanan
    $adaPemesanan = ModelPemesanan::where(
        'id_jadwal',
        $jadwal->id_jadwal
    )->exists();

    // Jika sudah ada pelanggan yang memesan
    if ($adaPemesanan) {
        return redirect()
            ->route('admin.jadwal.index')
            ->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah terdapat pelanggan yang melakukan pemesanan.'
            );
    }

    // Jika belum ada pemesanan, jadwal dapat dihapus
    $jadwal->delete();

    return redirect()
        ->route('admin.jadwal.index')
        ->with('success', 'Jadwal berhasil dihapus.');
}

}
