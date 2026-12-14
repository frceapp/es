<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiHasil extends Model
{
    protected $table = 'konsultasi_hasil';

    protected $fillable = [
        'konsultasi_id',
        'gangguan_id',
        'nilai_cf_akhir',
        'persentase',
        'tingkat_risiko',
        'status_diagnosa',
    ];

    protected function casts(): array
    {
        return [
            'nilai_cf_akhir' => 'float',
            'persentase' => 'float',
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
