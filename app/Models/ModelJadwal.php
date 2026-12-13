<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class ModelJadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = true;

    protected $fillable = [
        'id_kegiatan',
        'tanggal',
        'jam',
        'kuota',
    ];

    public static function getJadwalKegiatan(int $id_kegiatan): Collection
    {
        return self::where('id_kegiatan', $id_kegiatan)
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get([
                'id_jadwal',
                'id_kegiatan',
                'tanggal',
                'jam',
                'kuota',
            ]);
    }
}

