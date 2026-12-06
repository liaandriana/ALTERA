<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $primaryKey = 'id_kegiatan';

    protected $fillable = [
    'id_admin',
    'nama_kegiatan',
    'deskripsi',
    'harga',
    'lokasi',
    'gambar',
    'status_kegiatan',
];
}