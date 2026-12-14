<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\SkalaKeyakinan;
use App\Services\CertaintyFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosaController extends Controller
{
    public function __construct(
        private readonly CertaintyFactorService $cfService
    ) {}

    public function index(): View
    {
        $gejalaList = Gejala::query()
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('kode')
            ->get();

        $gangguanList = Gangguan::query()
            ->where('aktif', true)
            ->with(['aturan' => function ($query) {
                $query->where('aktif', true)
                    ->with('gejala')
                    ->orderBy('urutan')
                    ->orderBy('kode');
            }])
            ->orderBy('kode')
            ->get();

        $skalaList = SkalaKeyakinan::query()->orderBy('urutan')->get();

        $rulesPayload = $gangguanList->map(function (Gangguan $gangguan) {
            return [
                'id' => $gangguan->id,
                'kode' => $gangguan->kode,
                'nama' => $gangguan->nama,
                'saran_penanganan' => $gangguan->saran_penanganan,
                'aturan' => $gangguan->aturan
                    ->filter(fn ($a) => $a->gejala && $a->gejala->aktif)
                    ->map(fn ($a) => [
                        'kode' => $a->kode,
                        'gejala_id' => $a->gejala_id,
                        'kode_gejala' => $a->gejala->kode,
                        'deskripsi' => $a->gejala->deskripsi,
                        'mb' => (float) $a->bobot_mb,
                        'md' => (float) $a->bobot_md,
                        'cf_pakar' => round((float) $a->bobot_mb - (float) $a->bobot_md, 4),
                    ])
                    ->values()
                    ->all(),
            ];
        })->values()->all();

        $presets = [
            'kasus1' => [
                'nama_pekerja' => 'Alim Pradana (Simulasi Kasus 1)',
                'peran_pekerjaan' => 'Programmer / Admin WFH',
                'durasi_wfh_jam' => 8.5,
                'catatan_keluhan' => 'Kesemutan pada jari tangan dan nyeri pergelangan akibat mengetik tanpa wrist rest.',
                'answers' => [
                    'G01' => 0.8, 'G02' => 0.6, 'G03' => 0.6, 'G04' => 0.4,
                    'G05' => 0.8, 'G06' => 1.0, 'G07' => 0.4, 'G08' => 0.2,
                    'G09' => 0.0, 'G10' => 0.0, 'G11' => 0.0, 'G12' => 0.0,
                    'G13' => 0.8, 'G14' => 0.6,
                ],
            ],
            'kasus2' => [
                'nama_pekerja' => 'Nadia Kusuma (Simulasi Kasus 2)',
                'peran_pekerjaan' => 'Analis Data WFH',
                'durasi_wfh_jam' => 9.0,
                'catatan_keluhan' => 'Nyeri punggung bawah dominan akibat kursi makan tanpa penyangga lumbar.',
                'answers' => [
                    'G01' => 0.0, 'G02' => 0.2, 'G03' => 0.0, 'G04' => 0.0,
                    'G05' => 0.4, 'G06' => 0.0, 'G07' => 1.0, 'G08' => 0.8,
                    'G09' => 0.4, 'G10' => 0.6, 'G11' => 0.6, 'G12' => 0.8,
                    'G13' => 1.0, 'G14' => 0.8,
                ],
            ],
        ];

        return view('diagnosa.index', [
            'gejalaList' => $gejalaList,
            'gangguanList' => $gangguanList,
            'skalaList' => $skalaList,
            'rulesPayload' => $rulesPayload,
            'presets' => $presets,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pekerja' => ['required', 'string', 'max:120'],
            'peran_pekerjaan' => ['nullable', 'string', 'max:120'],
            'durasi_wfh_jam' => ['nullable', 'numeric', 'min:0.5', 'max:24'],
            'catatan_keluhan' => ['nullable', 'string', 'max:1000'],
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['required', 'numeric', 'min:0', 'max:1'],
        ], [
            'nama_pekerja.required' => 'Nama pekerja wajib diisi agar riwayat konsultasi mudah dikenali.',
            'durasi_wfh_jam.numeric' => 'Durasi WFH harus berupa angka jam (misal 8 atau 7.5).',
            'jawaban.required' => 'Silakan pilih tingkat keyakinan pada daftar gejala terlebih dahulu.',
        ]);

        $answers = [];
        foreach ($validated['jawaban'] as $gejalaId => $nilai) {
            $answers[(int) $gejalaId] = (float) $nilai;
        }

        $konsultasi = $this->cfService->persistConsultation([
            'nama_pekerja' => $validated['nama_pekerja'],
            'peran_pekerjaan' => $validated['peran_pekerjaan'] ?? null,
            'durasi_wfh_jam' => $validated['durasi_wfh_jam'] ?? null,
            'catatan_keluhan' => $validated['catatan_keluhan'] ?? null,
        ], $answers);

        return redirect()
            ->route('konsultasi.show', $konsultasi)
            ->with('status', "Diagnosa {$konsultasi->kode_kasus} berhasil dihitung dan disimpan ke riwayat konsultasi.");
    }

    public function guide(): View
    {
        $skalaList = SkalaKeyakinan::query()->orderBy('urutan')->get();
        $riskTiers = [
            ['rentang' => '0%', 'tingkat' => 'Tidak Terindikasi', 'level' => 'none', 'tindak_lanjut' => 'Pertahankan kebiasaan kerja ergonomis'],
            ['rentang' => '0,01% – 39,99%', 'tingkat' => 'Risiko Rendah', 'level' => 'low', 'tindak_lanjut' => 'Lakukan pencegahan & stretching rutin'],
            ['rentang' => '40,00% – 69,99%', 'tingkat' => 'Risiko Sedang', 'level' => 'moderate', 'tindak_lanjut' => 'Perbaiki ergonomi meja/kursi & monitor gejala'],
            ['rentang' => '70,00% – 84,99%', 'tingkat' => 'Risiko Tinggi', 'level' => 'high', 'tindak_lanjut' => 'Disarankan evaluasi medis / fisioterapi'],
            ['rentang' => '>= 85,00%', 'tingkat' => 'Risiko Sangat Tinggi', 'level' => 'critical', 'tindak_lanjut' => 'Segera konsultasi dokter spesialis'],
        ];

        $formulas = [
            ['tahap' => 1, 'nama' => 'CF Pakar (Rule)', 'rumus' => 'CF_pakar(H,E) = MB(H,E) - MD(H,E)', 'keterangan' => 'Selisih Measure of Belief (MB) dan Measure of Disbelief (MD) dari pakar kesehatan kerja.'],
            ['tahap' => 2, 'nama' => 'CF Gejala Tunggal', 'rumus' => 'CF_i = CF_pakar_i × CF_user_i', 'keterangan' => 'Mengalikan bobot pakar dengan tingkat keyakinan pengguna (0.0 – 1.0).'],
            ['tahap' => 3, 'nama' => 'Kombinasi CF (+ & +)', 'rumus' => 'CF_combine = CF_old + CF_i × (1 - CF_old)', 'keterangan' => 'Digunakan saat CF_old >= 0 dan CF_i >= 0 pada iterasi beruntun gejala ke-1 s.d. ke-n.'],
            ['tahap' => 4, 'nama' => 'Kombinasi CF (- & -)', 'rumus' => 'CF_combine = CF_old + CF_i × (1 + CF_old)', 'keterangan' => 'Digunakan saat kedua nilai CF bernilai negatif (< 0).'],
            ['tahap' => 5, 'nama' => 'Kombinasi CF Beda Tanda', 'rumus' => 'CF_combine = (CF_old + CF_i) / (1 - min(|CF_old|, |CF_i|))', 'keterangan' => 'Digunakan jika salah satu nilai CF bernilai positif dan lainnya negatif.'],
            ['tahap' => 6, 'nama' => 'Persentase Keyakinan', 'rumus' => 'Persentase = CF_akhir × 100%', 'keterangan' => 'Konversi nilai CF akhir menjadi persentase keyakinan deteksi dini gangguan.'],
        ];

        return view('panduan.index', compact('skalaList', 'riskTiers', 'formulas'));
    }
}
