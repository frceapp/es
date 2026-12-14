<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $fillable = [
        'kode',
        'deskripsi',
        'kategori',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function aturan(): HasMany
    {
        return $this->hasMany(Aturan::class, 'gejala_id');
    }

    public function jawabanKonsultasi(): HasMany
    {
        return $this->hasMany(KonsultasiJawaban::class, 'gejala_id');
    }
}
