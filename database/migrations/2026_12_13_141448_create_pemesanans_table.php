
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');

            $table->foreignId('id_pelanggan')
                ->constrained('pelanggan', 'id_pelanggan')
                ->restrictOnDelete();

            $table->foreignId('id_jadwal')
                ->constrained('jadwal', 'id_jadwal')
                ->restrictOnDelete();

            $table->integer('jumlah_peserta');

            $table->integer('total_harga');

            $table->enum('status_pemesanan', [
                'menunggu_pembayaran',
                'dibayar'
            ])->default('menunggu_pembayaran');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
