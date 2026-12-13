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
    Schema::create('faq', function (Blueprint $table) {
        $table->id('id_faq');

        $table->foreignId('id_admin')
            ->constrained('admins', 'id_admin')
            ->restrictOnDelete();

        $table->string('pertanyaan', 255);
        $table->text('jawaban');
    });
}

public function down(): void
{
    Schema::dropIfExists('faq');
}
};
