<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkalaKeyakinan extends Model
{
    protected $table = 'skala_keyakinan';

    protected $fillable = [
        'urutan',
        'label',
        'nilai_cf',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'nilai_cf' => 'float',
        ];
    }
}
