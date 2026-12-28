<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelFaq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Menampilkan daftar FAQ
    public function index()
    {
        $faq = ModelFaq::orderBy('id_faq', 'desc')->paginate(10);

        return view('admin.faq.index', compact('faq'));
    }

    // Menampilkan halaman tambah FAQ
    public function create()
    {
        return view('admin.faq.create');
    }

    // Menyimpan FAQ baru
    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'jawaban.required' => 'Jawaban wajib diisi.',
        ]);

        ModelFaq::create([
            'id_admin' => session('admin_id'),
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil ditambahkan.');
    }

    // Menampilkan halaman edit FAQ
    public function edit($id_faq)
    {
        $faq = ModelFaq::findOrFail($id_faq);

        return view('admin.faq.edit', compact('faq'));
    }

    // Memperbarui FAQ
    public function update(Request $request, $id_faq)
    {
        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'jawaban.required' => 'Jawaban wajib diisi.',
        ]);

        $faq = ModelFaq::findOrFail($id_faq);

        $faq->update([
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil diperbarui.');
    }

    // Menghapus FAQ
    public function destroy($id_faq)
    {
        $faq = ModelFaq::findOrFail($id_faq);

        $faq->delete();

        return redirect()
            ->route('admin.faq.index')
            ->with('success', 'FAQ berhasil dihapus.');
    }
}
