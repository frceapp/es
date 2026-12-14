<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiJawaban extends Model
{
    protected $table = 'konsultasi_jawaban';

    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'label_jawaban',
        'nilai_cf_user',
    ];

    protected function casts(): array
    {
        return [
            'nilai_cf_user' => 'float',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}
