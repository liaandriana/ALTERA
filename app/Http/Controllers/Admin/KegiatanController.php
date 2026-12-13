<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelKegiatan;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    // Menampilkan daftar kegiatan wisata
    public function index()
    {
        $kegiatan = ModelKegiatan::all();

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    // Menampilkan formulir tambah kegiatan
    public function create()
    {
        return view('admin.kegiatan.create');
    }

    // Menyimpan kegiatan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:150',
            'rencana_kegiatan' => 'required|string',
            'fasilitas' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_kegiatan' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi',
            'nama_kegiatan.max' => 'Nama kegiatan maksimal 100 karakter',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.integer' => 'Harga harus berupa angka',
            'harga.min' => 'Harga harus lebih dari 0',
            'lokasi.required' => 'Lokasi wajib diisi',
            'lokasi.max' => 'Lokasi maksimal 150 karakter',
            'rencana_kegiatan.required' => 'Rencana kegiatan wajib diisi',
            'fasilitas.required' => 'Fasilitas wajib diisi',
            'gambar.required' => 'Gambar kegiatan wajib diunggah',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB',
            'status_kegiatan.required' => 'Status kegiatan wajib dipilih',
            'status_kegiatan.in' => 'Status kegiatan tidak valid',
        ]);

        // Sementara menggunakan admin pertama
        $admin = Admin::firstOrFail();

        $validated['id_admin'] = $admin->id_admin;

        // Menyimpan gambar ke storage
        $validated['gambar'] = $request->file('gambar')
            ->store('kegiatan', 'public');

        ModelKegiatan::create($validated);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan');
    }

    // Menampilkan formulir edit kegiatan
    public function edit($id)
    {
        $kegiatan = ModelKegiatan::findOrFail($id);

        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    // Memperbarui data kegiatan
    public function update(Request $request, $id)
    {
        $kegiatan = ModelKegiatan::findOrFail($id);

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:150',
            'rencana_kegiatan' => 'required|string',
            'fasilitas' => 'required|string',
            'status_kegiatan' => 'required|in:aktif,nonaktif',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi',
            'nama_kegiatan.max' => 'Nama kegiatan maksimal 100 karakter',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.integer' => 'Harga harus berupa angka',
            'harga.min' => 'Harga harus lebih dari 0',
            'lokasi.required' => 'Lokasi wajib diisi',
            'lokasi.max' => 'Lokasi maksimal 150 karakter',
            'rencana_kegiatan.required' => 'Rencana kegiatan wajib diisi',
            'fasilitas.required' => 'Fasilitas wajib diisi',
            'status_kegiatan.required' => 'Status kegiatan wajib dipilih',
            'status_kegiatan.in' => 'Status kegiatan tidak valid',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB',
        ]);

        // Mengganti gambar jika admin mengunggah gambar baru
        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('kegiatan', 'public');
        }

        $kegiatan->update($validated);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui');
    }

    // Menghapus kegiatan
    public function destroy($id)
    {
        $kegiatan = ModelKegiatan::findOrFail($id);

        if ($kegiatan->gambar) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        $kegiatan->delete();

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus');
    }
}

