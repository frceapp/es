<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aturan extends Model
{
    protected $table = 'aturan';

    protected $fillable = [
        'kode',
        'gangguan_id',
        'gejala_id',
        'urutan',
        'bobot_mb',
        'bobot_md',
        'nilai_cf_pakar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'bobot_mb' => 'float',
            'bobot_md' => 'float',
            'nilai_cf_pakar' => 'float',
            'aktif' => 'boolean',
        ];
    }

    public function gangguan(): BelongsTo
    {
        return $this->belongsTo(Gangguan::class, 'gangguan_id');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}
