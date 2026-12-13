
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');

            $table->string('nama_pelanggan', 100);

            $table->string('email', 100)->unique();

            $table->string('no_telepon', 15);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
