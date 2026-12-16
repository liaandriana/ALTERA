<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelPembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'metode_bayar',
        'jumlah_bayar',
        'status_bayar',
        'tanggal_bayar',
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