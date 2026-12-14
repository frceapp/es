<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->foreignId('gangguan_id')->constrained('gangguan')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->cascadeOnDelete();
            $table->integer('urutan')->default(0);
            $table->decimal('bobot_mb', 6, 4);
            $table->decimal('bobot_md', 6, 4);
            $table->decimal('nilai_cf_pakar', 8, 4);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['gangguan_id', 'gejala_id'], 'uq_aturan_g_g');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan');
    }
};
