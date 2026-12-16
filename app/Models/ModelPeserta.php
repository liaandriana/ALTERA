<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelPeserta extends Model
{
    protected $table = 'peserta';

    protected $primaryKey = 'id_peserta';

    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'nama_peserta',
        'ukuran_sepatu',
    ];

    public function pemesanan(): BelongsTo
{
    return $this->belongsTo(
        ModelPemesanan::class,
        'id_pemesanan',
        'id_pemesanan'
    );
}
}
