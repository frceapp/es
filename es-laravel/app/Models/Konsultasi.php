<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'kode_kasus',
        'nama_pekerja',
        'peran_pekerjaan',
        'durasi_wfh_jam',
        'catatan_keluhan',
        'gangguan_dominan_id',
        'cf_dominan',
        'persentase_dominan',
        'tingkat_risiko_dominan',
        'status_kesetaraan',
        'kesimpulan',
        'tanggal_konsultasi',
    ];

    protected function casts(): array
    {
        return [
            'durasi_wfh_jam' => 'float',
            'cf_dominan' => 'float',
            'persentase_dominan' => 'float',
            'tanggal_konsultasi' => 'datetime',
        ];
    }

    public function gangguanDominan(): BelongsTo
    {
        return $this->belongsTo(Gangguan::class, 'gangguan_dominan_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(KonsultasiJawaban::class, 'konsultasi_id');
    }

    public function hasil(): HasMany
    {
        return $this->hasMany(KonsultasiHasil::class, 'konsultasi_id')->orderByDesc('nilai_cf_akhir');
    }

    public function iterasi(): HasMany
    {
        return $this->hasMany(KonsultasiIterasi::class, 'konsultasi_id')->orderBy('gangguan_id')->orderBy('iterasi_ke');
    }
}
