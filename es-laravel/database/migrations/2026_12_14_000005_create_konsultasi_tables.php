<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kasus', 30)->unique();
            $table->string('nama_pekerja', 120);
            $table->string('peran_pekerjaan', 120)->nullable();
            $table->decimal('durasi_wfh_jam', 4, 1)->nullable();
            $table->text('catatan_keluhan')->nullable();
            $table->foreignId('gangguan_dominan_id')->nullable()->constrained('gangguan')->nullOnDelete();
            $table->decimal('cf_dominan', 14, 10)->default(0);
            $table->decimal('persentase_dominan', 6, 2)->default(0);
            $table->string('tingkat_risiko_dominan', 60);
            $table->string('status_kesetaraan', 40);
            $table->text('kesimpulan');
            $table->timestamp('tanggal_konsultasi');
            $table->timestamps();
        });

        Schema::create('konsultasi_jawaban', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejala')->cascadeOnDelete();
            $table->string('label_jawaban', 80);
            $table->decimal('nilai_cf_user', 6, 4);
            $table->timestamps();

            $table->unique(['konsultasi_id', 'gejala_id'], 'uq_konsul_jwb');
        });

        Schema::create('konsultasi_hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('gangguan_id')->constrained('gangguan')->cascadeOnDelete();
            $table->decimal('nilai_cf_akhir', 14, 10);
            $table->decimal('persentase', 6, 2);
            $table->string('tingkat_risiko', 60);
            $table->string('status_diagnosa', 60);
            $table->timestamps();

            $table->unique(['konsultasi_id', 'gangguan_id'], 'uq_konsul_hsl');
        });

        Schema::create('konsultasi_iterasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained('konsultasi')->cascadeOnDelete();
            $table->foreignId('gangguan_id')->constrained('gangguan')->cascadeOnDelete();
            $table->foreignId('aturan_id')->nullable()->constrained('aturan')->nullOnDelete();
            $table->foreignId('gejala_id')->nullable()->constrained('gejala')->nullOnDelete();
            $table->integer('iterasi_ke');
            $table->string('kode_aturan', 20);
            $table->string('kode_gejala', 20);
            $table->text('deskripsi_gejala');
            $table->decimal('bobot_mb', 6, 4);
            $table->decimal('bobot_md', 6, 4);
            $table->decimal('cf_pakar', 8, 4);
            $table->decimal('cf_user', 6, 4);
            $table->decimal('cf_gejala', 14, 10);
            $table->decimal('cf_old', 14, 10);
            $table->decimal('cf_combine', 14, 10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_iterasi');
        Schema::dropIfExists('konsultasi_hasil');
        Schema::dropIfExists('konsultasi_jawaban');
        Schema::dropIfExists('konsultasi');
    }
};
