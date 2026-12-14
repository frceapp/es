<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gangguan extends Model
{
    protected $table = 'gangguan';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi_klinis',
        'saran_penanganan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function aturan(): HasMany
    {
        return $this->hasMany(Aturan::class, 'gangguan_id')->orderBy('urutan')->orderBy('kode');
    }

    public function hasilKonsultasi(): HasMany
    {
        return $this->hasMany(KonsultasiHasil::class, 'gangguan_id');
    }
}
