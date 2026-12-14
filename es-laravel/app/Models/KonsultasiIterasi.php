<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiIterasi extends Model
{
    protected $table = 'konsultasi_iterasi';

    protected $fillable = [
        'konsultasi_id',
        'gangguan_id',
        'aturan_id',
        'gejala_id',
        'iterasi_ke',
        'kode_aturan',
        'kode_gejala',
        'deskripsi_gejala',
        'bobot_mb',
        'bobot_md',
        'cf_pakar',
        'cf_user',
        'cf_gejala',
        'cf_old',
        'cf_combine',
    ];

    protected function casts(): array
    {
        return [
            'iterasi_ke' => 'integer',
            'bobot_mb' => 'float',
            'bobot_md' => 'float',
            'cf_pakar' => 'float',
            'cf_user' => 'float',
            'cf_gejala' => 'float',
            'cf_old' => 'float',
            'cf_combine' => 'float',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function gangguan(): BelongsTo
    {
        return $this->belongsTo(Gangguan::class, 'gangguan_id');
    }
}
