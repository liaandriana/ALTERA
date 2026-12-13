<?php

namespace App\Http\Controllers;

use App\Models\ModelKegiatan;
use Illuminate\Database\Eloquent\Collection;

class KatalogController extends Controller
{
    public function index()
    {
        $kegiatan = $this->getKegiatanAktif();

        $pesanKosong = $kegiatan->isEmpty()
            ? 'Belum ada kegiatan wisata yang tersedia.'
            : null;

        return view('pelanggan.katalog', compact(
            'kegiatan',
            'pesanKosong'
        ));
    }

    public function getKegiatanAktif(): Collection
    {
        return ModelKegiatan::getKegiatanAktif();
    }
}
