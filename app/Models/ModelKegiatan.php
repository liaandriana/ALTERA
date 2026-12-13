<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class ModelKegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $primaryKey = 'id_kegiatan';

    public $timestamps = true;

   protected $fillable = [
    'id_admin',
    'nama_kegiatan',
    'deskripsi',
    'harga',
    'lokasi',
    'rencana_kegiatan',
    'fasilitas',
    'gambar',
    'status_kegiatan',
];
    public static function getKegiatanAktif(): Collection
    {
        return self::where('status_kegiatan', 'aktif')
            ->get([
                'id_kegiatan',
                'id_admin',
                'nama_kegiatan',
                'deskripsi',
                'harga',
                'lokasi',
                'gambar',
                'status_kegiatan',
            ]);
    }
}