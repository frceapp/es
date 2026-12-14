<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\SkalaKeyakinan;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        if (SkalaKeyakinan::query()->count() === 0) {
            $scales = [
                ['urutan' => 1, 'label' => 'Tidak', 'nilai_cf' => 0.0, 'keterangan' => 'Gejala sama sekali tidak dialami'],
                ['urutan' => 2, 'label' => 'Tidak Tahu / Ragu', 'nilai_cf' => 0.2, 'keterangan' => 'Sangat ragu apakah gejala muncul'],
                ['urutan' => 3, 'label' => 'Sedikit Yakin', 'nilai_cf' => 0.4, 'keterangan' => 'Gejala kadang muncul ringan'],
                ['urutan' => 4, 'label' => 'Cukup Yakin', 'nilai_cf' => 0.6, 'keterangan' => 'Gejala cukup sering terasa saat WFH'],
                ['urutan' => 5, 'label' => 'Yakin', 'nilai_cf' => 0.8, 'keterangan' => 'Gejala jelas dan sering mengganggu'],
                ['urutan' => 6, 'label' => 'Sangat Yakin', 'nilai_cf' => 1.0, 'keterangan' => 'Gejala pasti dan sangat dominan'],
            ];

            foreach ($scales as $scale) {
                SkalaKeyakinan::create($scale);
            }
        }

        $gangguanData = [
            [
                'kode' => 'P01',
                'nama' => 'Carpal Tunnel Syndrome (CTS)',
                'deskripsi_klinis' => 'Gangguan kompresi saraf medianus pada terowongan karpal pergelangan tangan akibat aktivitas mengetik/mouse berulang dan posisi pergelangan tidak ergonomis saat WFH.',
                'saran_penanganan' => 'Gunakan wrist rest/keyboard ergonomis, atur sudut siku 90°, lakukan peregangan tangan tiap 1 jam, kompres dingin jika nyeri, dan konsultasi dokter saraf/rehabilitasi medik bila gejala berlanjut.',
                'aktif' => true,
            ],
            [
                'kode' => 'P02',
                'nama' => 'Low Back Pain (LBP)',
                'deskripsi_klinis' => 'Nyeri otot atau saraf pada area punggung bawah (lumbal) akibat duduk statis berkepanjangan, postur membungkuk, atau penggunaan kursi kerja tanpa penyangga lumbar saat WFH.',
                'saran_penanganan' => 'Gunakan kursi ergonomis dengan penyangga lumbar, atur layar sejajar mata, terapkan aturan berdiri/stretching tiap 45-60 menit, perkuat otot core, dan periksa ke dokter bila nyeri menjalar ke kaki.',
                'aktif' => true,
            ],
        ];

        $gangguanMap = [];
        foreach ($gangguanData as $item) {
            $record = Gangguan::query()->where('kode', $item['kode'])->first();
            if (! $record) {
                $record = Gangguan::create($item);
            }
            $gangguanMap[$item['kode']] = $record;
        }

        $gejalaData = [
            ['kode' => 'G01', 'deskripsi' => 'Kesemutan atau mati rasa pada ibu jari, jari telunjuk, dan jari tengah', 'kategori' => 'Khas CTS', 'urutan' => 1],
            ['kode' => 'G02', 'deskripsi' => 'Nyeri atau rasa terbakar di pergelangan tangan menjalar ke telapak/lengan bawah', 'kategori' => 'Khas CTS', 'urutan' => 2],
            ['kode' => 'G03', 'deskripsi' => 'Kesemutan/nyeri tangan memburuk pada malam hari atau saat bangun tidur', 'kategori' => 'Khas CTS', 'urutan' => 3],
            ['kode' => 'G04', 'deskripsi' => 'Kelemahan genggaman tangan atau sering menjatuhkan benda kecil', 'kategori' => 'Khas CTS', 'urutan' => 4],
            ['kode' => 'G05', 'deskripsi' => 'Kaku/nyeri pergelangan tangan setelah mengetik atau memakai mouse > 2 jam', 'kategori' => 'Khas CTS', 'urutan' => 5],
            ['kode' => 'G06', 'deskripsi' => 'Posisi pergelangan tangan sering tertekuk pada meja kerja tanpa wrist rest', 'kategori' => 'Faktor Ergonomi CTS', 'urutan' => 6],
            ['kode' => 'G07', 'deskripsi' => 'Nyeri tumpul, pegal, atau tegang pada area punggung bawah (pinggang)', 'kategori' => 'Khas LBP', 'urutan' => 7],
            ['kode' => 'G08', 'deskripsi' => 'Nyeri punggung bawah bertambah parah saat duduk lama (> 2 jam) atau membungkuk', 'kategori' => 'Khas LBP', 'urutan' => 8],
            ['kode' => 'G09', 'deskripsi' => 'Nyeri menjalar dari pinggang ke bokong, paha belakang, atau tungkai', 'kategori' => 'Khas LBP', 'urutan' => 9],
            ['kode' => 'G10', 'deskripsi' => 'Kaku punggung bawah saat bangkit dari duduk atau bangun tidur pagi hari', 'kategori' => 'Khas LBP', 'urutan' => 10],
            ['kode' => 'G11', 'deskripsi' => 'Kesulitan mempertahankan postur duduk tegak karena kelelahan otot pinggang', 'kategori' => 'Khas LBP', 'urutan' => 11],
            ['kode' => 'G12', 'deskripsi' => 'Bekerja WFH di kursi tanpa penyangga lumbar (kursi makan/lesehan/kasur)', 'kategori' => 'Faktor Ergonomi LBP', 'urutan' => 12],
            ['kode' => 'G13', 'deskripsi' => 'Durasi kerja di depan laptop/komputer saat WFH lebih dari 6 jam per hari', 'kategori' => 'Faktor Risiko Bersama', 'urutan' => 13],
            ['kode' => 'G14', 'deskripsi' => 'Jarang melakukan peregangan (stretching) atau micro-break setiap 1 jam kerja', 'kategori' => 'Faktor Risiko Bersama', 'urutan' => 14],
        ];

        $gejalaMap = [];
        foreach ($gejalaData as $item) {
            $record = Gejala::query()->where('kode', $item['kode'])->first();
            if (! $record) {
                $record = Gejala::create([...$item, 'aktif' => true]);
            }
            $gejalaMap[$item['kode']] = $record;
        }

        $aturanData = [
            ['kode' => 'R01', 'gangguan' => 'P01', 'gejala' => 'G01', 'urutan' => 1, 'mb' => 0.85, 'md' => 0.05],
            ['kode' => 'R02', 'gangguan' => 'P01', 'gejala' => 'G02', 'urutan' => 2, 'mb' => 0.80, 'md' => 0.10],
            ['kode' => 'R03', 'gangguan' => 'P01', 'gejala' => 'G03', 'urutan' => 3, 'mb' => 0.80, 'md' => 0.15],
            ['kode' => 'R04', 'gangguan' => 'P01', 'gejala' => 'G04', 'urutan' => 4, 'mb' => 0.75, 'md' => 0.15],
            ['kode' => 'R05', 'gangguan' => 'P01', 'gejala' => 'G05', 'urutan' => 5, 'mb' => 0.70, 'md' => 0.15],
            ['kode' => 'R06', 'gangguan' => 'P01', 'gejala' => 'G06', 'urutan' => 6, 'mb' => 0.60, 'md' => 0.20],
            ['kode' => 'R07', 'gangguan' => 'P01', 'gejala' => 'G13', 'urutan' => 7, 'mb' => 0.55, 'md' => 0.20],
            ['kode' => 'R08', 'gangguan' => 'P01', 'gejala' => 'G14', 'urutan' => 8, 'mb' => 0.50, 'md' => 0.20],
            ['kode' => 'R09', 'gangguan' => 'P02', 'gejala' => 'G07', 'urutan' => 1, 'mb' => 0.85, 'md' => 0.05],
            ['kode' => 'R10', 'gangguan' => 'P02', 'gejala' => 'G08', 'urutan' => 2, 'mb' => 0.80, 'md' => 0.10],
            ['kode' => 'R11', 'gangguan' => 'P02', 'gejala' => 'G09', 'urutan' => 3, 'mb' => 0.80, 'md' => 0.15],
            ['kode' => 'R12', 'gangguan' => 'P02', 'gejala' => 'G10', 'urutan' => 4, 'mb' => 0.75, 'md' => 0.15],
            ['kode' => 'R13', 'gangguan' => 'P02', 'gejala' => 'G11', 'urutan' => 5, 'mb' => 0.70, 'md' => 0.15],
            ['kode' => 'R14', 'gangguan' => 'P02', 'gejala' => 'G12', 'urutan' => 6, 'mb' => 0.65, 'md' => 0.20],
            ['kode' => 'R15', 'gangguan' => 'P02', 'gejala' => 'G13', 'urutan' => 7, 'mb' => 0.60, 'md' => 0.20],
            ['kode' => 'R16', 'gangguan' => 'P02', 'gejala' => 'G14', 'urutan' => 8, 'mb' => 0.55, 'md' => 0.20],
        ];

        foreach ($aturanData as $item) {
            if (Aturan::query()->where('kode', $item['kode'])->exists()) {
                continue;
            }

            Aturan::create([
                'kode' => $item['kode'],
                'gangguan_id' => $gangguanMap[$item['gangguan']]->id,
                'gejala_id' => $gejalaMap[$item['gejala']]->id,
                'urutan' => $item['urutan'],
                'bobot_mb' => $item['mb'],
                'bobot_md' => $item['md'],
                'nilai_cf_pakar' => round($item['mb'] - $item['md'], 4),
                'aktif' => true,
            ]);
        }
    }
}
