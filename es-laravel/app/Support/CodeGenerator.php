<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class CodeGenerator
{
    /**
     * Hasilkan kode berawalan berikutnya (mis. P03, G15, R17) dari kolom kode yang sudah ada.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function next(string $modelClass, string $column, string $prefix): string
    {
        $codes = $modelClass::query()->pluck($column);
        $max = 0;

        foreach ($codes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        return $prefix . str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
    }
}
