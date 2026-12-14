<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skala_keyakinan', function (Blueprint $table) {
            $table->id();
            $table->integer('urutan');
            $table->string('label', 80);
            $table->decimal('nilai_cf', 6, 4);
            $table->string('keterangan', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skala_keyakinan');
    }
};
