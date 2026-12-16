<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelPelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'id_pelanggan';

    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'no_telepon',
    ];

    public function pemesanan(): HasMany
    {
    return $this->hasMany(
        ModelPemesanan::class,
        'id_pelanggan',
        'id_pelanggan'
    );
    }
}
