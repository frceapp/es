<?php

namespace App\Providers;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            try {
                $view->with('navCounts', [
                    'konsultasi' => Konsultasi::query()->count(),
                    'gangguan' => Gangguan::query()->count(),
                    'gejala' => Gejala::query()->count(),
                    'aturan' => Aturan::query()->count(),
                ]);
            } catch (Throwable) {
                $view->with('navCounts', [
                    'konsultasi' => 0,
                    'gangguan' => 0,
                    'gejala' => 0,
                    'aturan' => 0,
                ]);
            }
        });
    }
}
