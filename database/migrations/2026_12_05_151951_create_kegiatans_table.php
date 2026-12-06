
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
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id('id_kegiatan');

            $table->foreignId('id_admin')
                ->constrained('admins', 'id_admin')
                ->onDelete('restrict');

            $table->string('nama_kegiatan', 100);
            $table->text('deskripsi');
            $table->unsignedInteger('harga');
            $table->string('lokasi', 150);

            $table->enum('status_kegiatan', ['aktif', 'nonaktif'])
                ->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
