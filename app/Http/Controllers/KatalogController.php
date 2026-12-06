<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;

class KatalogController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::where('status_kegiatan', 'aktif')->get();

        return view('pelanggan.katalog', compact('kegiatan'));
    }
}