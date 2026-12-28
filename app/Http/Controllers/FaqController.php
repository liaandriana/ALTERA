<?php

namespace App\Http\Controllers;

use App\Models\ModelFaq;

class FaqController extends Controller
{
    // Menampilkan FAQ kepada pelanggan
    public function index()
    {
        $faq = ModelFaq::orderBy('id_faq', 'asc')->get();

        $pesanKosong = 'Belum ada pertanyaan yang tersedia.';

        return view('halaman_faq', compact('faq', 'pesanKosong'));
    }
}
