<?php

namespace App\Http\Controllers;

use App\Models\ModelKegiatan;
use App\Models\ModelJadwal;

class DetailJadwalController extends Controller
{
    public function index(int $id_kegiatan)
    {
        $detail = $this->getDetailKegiatan($id_kegiatan);
        $jadwal = $this->getJadwalKegiatan($id_kegiatan);

        if (!$detail) {
            abort(404);
        }

        return view('pelanggan.halaman_detail_jadwal', compact(
            'detail',
            'jadwal'
        ));
    }

    public function getDetailKegiatan(int $id_kegiatan)
    {
        return ModelKegiatan::where('id_kegiatan', $id_kegiatan)
            ->first();
    }

    public function getJadwalKegiatan(int $id_kegiatan)
    {
        return ModelJadwal::getJadwalKegiatan($id_kegiatan);
    }
}
