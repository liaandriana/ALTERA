<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('pembayaran', function (Blueprint $table) {
        $table->id('id_pembayaran');

        $table->foreignId('id_pemesanan')
            ->constrained('pemesanan', 'id_pemesanan')
            ->restrictOnDelete();

        $table->string('metode_bayar');
        $table->integer('jumlah_bayar');

        $table->enum('status_bayar', [
            'proses',
            'berhasil',
            'gagal'
        ]);

        $table->dateTime('tanggal_bayar')->nullable();
    });
}

public function down(): void
{
    Schema::dropIfExists('pembayaran');
}
};
