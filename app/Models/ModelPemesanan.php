<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ModelPemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $primaryKey = 'id_pemesanan';

    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'id_jadwal',
        'jumlah_peserta',
        'total_harga',
        'status_pemesanan',
    ];

    public function pelanggan(): BelongsTo
{
    return $this->belongsTo(
        ModelPelanggan::class,
        'id_pelanggan',
        'id_pelanggan'
    );
}

public function jadwal(): BelongsTo
{
    return $this->belongsTo(
        ModelJadwal::class,
        'id_jadwal',
        'id_jadwal'
    );
}

public function peserta(): HasMany
{
    return $this->hasMany(
        ModelPeserta::class,
        'id_pemesanan',
        'id_pemesanan'
    );
}

public function pembayaran(): HasOne
{
    return $this->hasOne(
        ModelPembayaran::class,
        'id_pemesanan',
        'id_pemesanan'
    );
}
}
