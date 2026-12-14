<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Services\CertaintyFactorService;
use Illuminate\Database\Seeder;

class KonsultasiSeeder extends Seeder
{
    public function run(): void
    {
        if (Konsultasi::query()->count() > 0) {
            return;
        }

        $cfService = app(CertaintyFactorService::class);
        $gejalaIdsByCode = Gejala::query()->pluck('id', 'kode');

        $cases = [
            [
                'profile' => [
                    'kode_kasus' => 'K01',
                    'nama_pekerja' => 'Alim Pradana (Kasus Uji 1)',
                    'peran_pekerjaan' => 'Programmer / Admin WFH',
                    'durasi_wfh_jam' => 8.5,
                    'catatan_keluhan' => 'Kesemutan kuat pada ibu jari hingga jari tengah, posisi pergelangan sering tertekuk saat mengetik tanpa wrist rest.',
                    'tanggal_konsultasi' => now()->subDays(5),
                ],
                'answers' => [
                    'G01' => 0.8, 'G02' => 0.6, 'G03' => 0.6, 'G04' => 0.4,
                    'G05' => 0.8, 'G06' => 1.0, 'G07' => 0.4, 'G08' => 0.2,
                    'G09' => 0.0, 'G10' => 0.0, 'G11' => 0.0, 'G12' => 0.0,
                    'G13' => 0.8, 'G14' => 0.6,
                ],
            ],
            [
                'profile' => [
                    'kode_kasus' => 'K02',
                    'nama_pekerja' => 'Nadia Kusuma (Kasus Uji 2)',
                    'peran_pekerjaan' => 'Analis Data & Keuangan',
                    'durasi_wfh_jam' => 9.0,
                    'catatan_keluhan' => 'Nyeri pinggang dominan akibat bekerja lama menggunakan kursi makan tanpa penyangga lumbar.',
                    'tanggal_konsultasi' => now()->subDays(4),
                ],
                'answers' => [
                    'G01' => 0.0, 'G02' => 0.2, 'G03' => 0.0, 'G04' => 0.0,
                    'G05' => 0.4, 'G06' => 0.0, 'G07' => 1.0, 'G08' => 0.8,
                    'G09' => 0.4, 'G10' => 0.6, 'G11' => 0.6, 'G12' => 0.8,
                    'G13' => 1.0, 'G14' => 0.8,
                ],
            ],
            [
                'profile' => [
                    'kode_kasus' => 'K03',
                    'nama_pekerja' => 'Raka Pratama',
                    'peran_pekerjaan' => 'Desainer UI/UX',
                    'durasi_wfh_jam' => 7.5,
                    'catatan_keluhan' => 'Pegangan mouse terasa kaku pada sore hari dan pinggang mulai pegal setelah sesi desain panjang.',
                    'tanggal_konsultasi' => now()->subDays(3),
                ],
                'answers' => [
                    'G01' => 0.4, 'G02' => 0.4, 'G03' => 0.2, 'G04' => 0.0,
                    'G05' => 0.6, 'G06' => 0.6, 'G07' => 0.6, 'G08' => 0.4,
                    'G09' => 0.0, 'G10' => 0.4, 'G11' => 0.4, 'G12' => 0.4,
                    'G13' => 0.6, 'G14' => 0.6,
                ],
            ],
            [
                'profile' => [
                    'kode_kasus' => 'K04',
                    'nama_pekerja' => 'Sinta Maharani',
                    'peran_pekerjaan' => 'Content Writer Remote',
                    'durasi_wfh_jam' => 7.0,
                    'catatan_keluhan' => 'Mulai merasa pegal ringan di pergelangan setelah mengetik artikel maraton, kursi sudah cukup baik.',
                    'tanggal_konsultasi' => now()->subDays(2),
                ],
                'answers' => [
                    'G01' => 0.2, 'G02' => 0.0, 'G03' => 0.0, 'G04' => 0.0,
                    'G05' => 0.4, 'G06' => 0.4, 'G07' => 0.2, 'G08' => 0.0,
                    'G09' => 0.0, 'G10' => 0.0, 'G11' => 0.0, 'G12' => 0.0,
                    'G13' => 0.4, 'G14' => 0.2,
                ],
            ],
            [
                'profile' => [
                    'kode_kasus' => 'K05',
                    'nama_pekerja' => 'Dimas Nugroho',
                    'peran_pekerjaan' => 'Customer Support Specialist',
                    'durasi_wfh_jam' => 6.0,
                    'catatan_keluhan' => 'Mengalami kekakuan pinggang di pagi hari karena terkadang bekerja sambil lesehan.',
                    'tanggal_konsultasi' => now()->subDay(),
                ],
                'answers' => [
                    'G01' => 0.0, 'G02' => 0.0, 'G03' => 0.0, 'G04' => 0.0,
                    'G05' => 0.2, 'G06' => 0.0, 'G07' => 0.6, 'G08' => 0.4,
                    'G09' => 0.0, 'G10' => 0.4, 'G11' => 0.2, 'G12' => 0.6,
                    'G13' => 0.2, 'G14' => 0.4,
                ],
            ],
            [
                'profile' => [
                    'kode_kasus' => 'K06',
                    'nama_pekerja' => 'Laras Widyawati',
                    'peran_pekerjaan' => 'Product Manager',
                    'durasi_wfh_jam' => 6.5,
                    'catatan_keluhan' => 'Menggunakan meja berdiri-duduk ergonomis, kursi lumbar, dan rutin micro-break tiap jam.',
                    'tanggal_konsultasi' => now()->subHours(6),
                ],
                'answers' => [
                    'G01' => 0.0, 'G02' => 0.0, 'G03' => 0.0, 'G04' => 0.0,
                    'G05' => 0.0, 'G06' => 0.0, 'G07' => 0.0, 'G08' => 0.0,
                    'G09' => 0.0, 'G10' => 0.0, 'G11' => 0.0, 'G12' => 0.0,
                    'G13' => 0.0, 'G14' => 0.0,
                ],
            ],
        ];

        foreach ($cases as $case) {
            $mappedAnswers = [];
            foreach ($case['answers'] as $code => $val) {
                $gejalaId = $gejalaIdsByCode[$code] ?? null;
                if ($gejalaId) {
                    $mappedAnswers[$gejalaId] = $val;
                }
            }

            $cfService->persistConsultation($case['profile'], $mappedAnswers);
        }
    }
}
