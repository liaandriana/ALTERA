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
    Schema::create('peserta', function (Blueprint $table) {
        $table->id('id_peserta');

        $table->foreignId('id_pemesanan')
            ->constrained('pemesanan', 'id_pemesanan')
            ->restrictOnDelete();

        $table->string('nama_peserta', 100);
        $table->decimal('ukuran_sepatu', 4, 1);
    });
}

public function down(): void
{
    Schema::dropIfExists('peserta');
}
};
