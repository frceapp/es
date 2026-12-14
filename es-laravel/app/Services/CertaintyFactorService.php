<?php

namespace App\Services;

use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\KonsultasiHasil;
use App\Models\KonsultasiIterasi;
use App\Models\KonsultasiJawaban;
use App\Models\SkalaKeyakinan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CertaintyFactorService
{
    /**
     * Gabungkan dua nilai Certainty Factor berdasarkan tanda keduanya.
     */
    public function combine(float $cfOld, float $cfNew): float
    {
        if ($cfOld >= 0.0 && $cfNew >= 0.0) {
            return $cfOld + $cfNew * (1.0 - $cfOld);
        }

        if ($cfOld < 0.0 && $cfNew < 0.0) {
            return $cfOld + $cfNew * (1.0 + $cfOld);
        }

        $denominator = 1.0 - min(abs($cfOld), abs($cfNew));

        return $denominator > 0.0 ? ($cfOld + $cfNew) / $denominator : 0.0;
    }

    /**
     * Klasifikasi tingkat risiko berdasarkan nilai CF akhir.
     *
     * @return array{label: string, tindak_lanjut: string, level: string}
     */
    public function classifyRisk(float $cf): array
    {
        if ($cf <= 0.0) {
            return [
                'label' => 'Tidak Terindikasi',
                'tindak_lanjut' => 'Pertahankan kebiasaan kerja ergonomis',
                'level' => 'none',
            ];
        }

        if ($cf < 0.4) {
            return [
                'label' => 'Risiko Rendah',
                'tindak_lanjut' => 'Lakukan pencegahan & stretching rutin',
                'level' => 'low',
            ];
        }

        if ($cf < 0.7) {
            return [
                'label' => 'Risiko Sedang',
                'tindak_lanjut' => 'Perbaiki ergonomi meja/kursi & monitor gejala',
                'level' => 'moderate',
            ];
        }

        if ($cf < 0.85) {
            return [
                'label' => 'Risiko Tinggi',
                'tindak_lanjut' => 'Disarankan evaluasi medis / fisioterapi',
                'level' => 'high',
            ];
        }

        return [
            'label' => 'Risiko Sangat Tinggi',
            'tindak_lanjut' => 'Segera konsultasi dokter spesialis',
            'level' => 'critical',
        ];
    }

    /**
     * Jalankan perhitungan Certainty Factor untuk seluruh gangguan aktif.
     *
     * @param  array<int, float>  $answersByGejalaId
     * @return array{
     *     hasil: array<int, array<string, mixed>>,
     *     iterasi: array<int, array<string, mixed>>,
     *     gangguan_dominan: ?Gangguan,
     *     cf_dominan: float,
     *     persentase_dominan: float,
     *     tingkat_risiko_dominan: string,
     *     status_kesetaraan: string,
     *     kesimpulan: string
     * }
     */
    public function evaluate(array $answersByGejalaId): array
    {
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

        $hasilList = [];
        $iterasiList = [];

        foreach ($gangguanList as $gangguan) {
            $cfRunning = 0.0;
            $stepIndex = 0;

            foreach ($gangguan->aturan as $aturan) {
                if (! $aturan->gejala || ! $aturan->gejala->aktif) {
                    continue;
                }

                $cfPakar = round((float) $aturan->bobot_mb - (float) $aturan->bobot_md, 4);
                $cfUser = (float) ($answersByGejalaId[$aturan->gejala_id] ?? 0.0);
                $cfGejala = $cfPakar * $cfUser;
                $cfOld = $stepIndex === 0 ? 0.0 : $cfRunning;
                $cfCombine = $stepIndex === 0 ? $cfGejala : $this->combine($cfOld, $cfGejala);
                $cfRunning = $cfCombine;
                $stepIndex++;

                $iterasiList[] = [
                    'gangguan_id' => $gangguan->id,
                    'aturan_id' => $aturan->id,
                    'gejala_id' => $aturan->gejala_id,
                    'iterasi_ke' => $stepIndex,
                    'kode_aturan' => $aturan->kode,
                    'kode_gejala' => $aturan->gejala->kode,
                    'deskripsi_gejala' => $aturan->gejala->deskripsi,
                    'bobot_mb' => (float) $aturan->bobot_mb,
                    'bobot_md' => (float) $aturan->bobot_md,
                    'cf_pakar' => $cfPakar,
                    'cf_user' => $cfUser,
                    'cf_gejala' => $cfGejala,
                    'cf_old' => $cfOld,
                    'cf_combine' => $cfCombine,
                ];
            }

            $risk = $this->classifyRisk($cfRunning);
            $persentase = round(max(0.0, $cfRunning) * 100.0, 2);

            $hasilList[] = [
                'gangguan' => $gangguan,
                'gangguan_id' => $gangguan->id,
                'nilai_cf_akhir' => $cfRunning,
                'persentase' => $persentase,
                'tingkat_risiko' => $risk['label'],
                'tindak_lanjut' => $risk['tindak_lanjut'],
                'status_diagnosa' => 'Tidak Ada Indikasi',
            ];
        }

        usort($hasilList, fn (array $a, array $b) => $b['nilai_cf_akhir'] <=> $a['nilai_cf_akhir']);

        $maxCf = $hasilList[0]['nilai_cf_akhir'] ?? 0.0;

        if ($maxCf <= 0.0) {
            return [
                'hasil' => $hasilList,
                'iterasi' => $iterasiList,
                'gangguan_dominan' => null,
                'cf_dominan' => 0.0,
                'persentase_dominan' => 0.0,
                'tingkat_risiko_dominan' => 'Tidak Terindikasi',
                'status_kesetaraan' => 'TIDAK_TERINDIKASI',
                'kesimpulan' => 'KESIMPULAN: Pekerja WFH tidak menunjukkan indikasi gangguan muskuloskeletal berdasarkan gejala yang dilaporkan. Pertahankan postur dan kebiasaan kerja ergonomis.',
            ];
        }

        $tiedTopIndices = [];
        foreach ($hasilList as $idx => $item) {
            if (abs($item['nilai_cf_akhir'] - $maxCf) < 1e-9) {
                $tiedTopIndices[] = $idx;
            }
        }

        $isTied = count($tiedTopIndices) > 1;
        foreach ($hasilList as $idx => &$item) {
            if ($item['nilai_cf_akhir'] <= 0.0) {
                $item['status_diagnosa'] = 'Tidak Ada Indikasi';
            } elseif (in_array($idx, $tiedTopIndices, true)) {
                $item['status_diagnosa'] = $isTied ? 'RISIKO SETARA' : 'GANGGUAN DOMINAN (UTAMA)';
            } else {
                $item['status_diagnosa'] = 'Gangguan Sekunder / Penyerta';
            }
        }
        unset($item);

        $top = $hasilList[0];
        /** @var Gangguan $topGangguan */
        $topGangguan = $top['gangguan'];

        $kesimpulan = $this->buildConclusion($hasilList, $isTied);

        return [
            'hasil' => $hasilList,
            'iterasi' => $iterasiList,
            'gangguan_dominan' => $topGangguan,
            'cf_dominan' => $top['nilai_cf_akhir'],
            'persentase_dominan' => $top['persentase'],
            'tingkat_risiko_dominan' => $top['tingkat_risiko'],
            'status_kesetaraan' => $isTied ? 'SETARA' : 'DOMINAN',
            'kesimpulan' => $kesimpulan,
        ];
    }

    /**
     * Simpan atau perbarui konsultasi lengkap beserta jawaban, hasil akhir, dan log iterasi CF.
     *
     * @param  array<string, mixed>  $profile
     * @param  array<int, float>  $answersByGejalaId
     */
    public function persistConsultation(array $profile, array $answersByGejalaId, ?Konsultasi $existing = null): Konsultasi
    {
        return DB::transaction(function () use ($profile, $answersByGejalaId, $existing) {
            $evaluation = $this->evaluate($answersByGejalaId);
            $scaleLabels = $this->scaleLabelsByValue();
            $activeSymptoms = Gejala::query()->where('aktif', true)->orderBy('urutan')->orderBy('kode')->get();

            if ($existing) {
                $konsultasi = $existing;
                $konsultasi->jawaban()->delete();
                $konsultasi->hasil()->delete();
                $konsultasi->iterasi()->delete();
            } else {
                $konsultasi = new Konsultasi();
                $konsultasi->kode_kasus = $profile['kode_kasus'] ?? $this->generateNextCaseCode();
            }

            $konsultasi->fill([
                'nama_pekerja' => $profile['nama_pekerja'],
                'peran_pekerjaan' => $profile['peran_pekerjaan'] ?? null,
                'durasi_wfh_jam' => $profile['durasi_wfh_jam'] ?? null,
                'catatan_keluhan' => $profile['catatan_keluhan'] ?? null,
                'gangguan_dominan_id' => $evaluation['gangguan_dominan']?->id,
                'cf_dominan' => $evaluation['cf_dominan'],
                'persentase_dominan' => $evaluation['persentase_dominan'],
                'tingkat_risiko_dominan' => $evaluation['tingkat_risiko_dominan'],
                'status_kesetaraan' => $evaluation['status_kesetaraan'],
                'kesimpulan' => $evaluation['kesimpulan'],
                'tanggal_konsultasi' => $profile['tanggal_konsultasi'] ?? ($existing?->tanggal_konsultasi ?? now()),
            ]);
            $konsultasi->save();

            foreach ($activeSymptoms as $gejala) {
                $cfVal = (float) ($answersByGejalaId[$gejala->id] ?? 0.0);
                $labelKey = number_format($cfVal, 2, '.', '');
                KonsultasiJawaban::create([
                    'konsultasi_id' => $konsultasi->id,
                    'gejala_id' => $gejala->id,
                    'label_jawaban' => $scaleLabels[$labelKey] ?? 'Tidak',
                    'nilai_cf_user' => $cfVal,
                ]);
            }

            foreach ($evaluation['hasil'] as $row) {
                KonsultasiHasil::create([
                    'konsultasi_id' => $konsultasi->id,
                    'gangguan_id' => $row['gangguan_id'],
                    'nilai_cf_akhir' => $row['nilai_cf_akhir'],
                    'persentase' => $row['persentase'],
                    'tingkat_risiko' => $row['tingkat_risiko'],
                    'status_diagnosa' => $row['status_diagnosa'],
                ]);
            }

            foreach ($evaluation['iterasi'] as $step) {
                KonsultasiIterasi::create([
                    'konsultasi_id' => $konsultasi->id,
                    ...$step,
                ]);
            }

            return $konsultasi->fresh(['gangguanDominan', 'jawaban.gejala', 'hasil.gangguan', 'iterasi']);
        });
    }

    /**
     * Hitung ulang seluruh konsultasi tersimpan saat basis pengetahuan berubah.
     */
    public function recalculateAll(): int
    {
        $consultations = Konsultasi::query()->with('jawaban')->get();
        $count = 0;

        foreach ($consultations as $konsultasi) {
            $answers = [];
            foreach ($konsultasi->jawaban as $jwb) {
                $answers[$jwb->gejala_id] = (float) $jwb->nilai_cf_user;
            }

            $this->persistConsultation([
                'nama_pekerja' => $konsultasi->nama_pekerja,
                'peran_pekerjaan' => $konsultasi->peran_pekerjaan,
                'durasi_wfh_jam' => $konsultasi->durasi_wfh_jam,
                'catatan_keluhan' => $konsultasi->catatan_keluhan,
                'tanggal_konsultasi' => $konsultasi->tanggal_konsultasi,
            ], $answers, $konsultasi);

            $count++;
        }

        return $count;
    }

    /**
     * @return Collection<int, SkalaKeyakinan>
     */
    public function getScaleOptions(): Collection
    {
        return SkalaKeyakinan::query()->orderBy('urutan')->get();
    }

    public function generateNextCaseCode(): string
    {
        $codes = Konsultasi::query()->pluck('kode_kasus');
        $maxNum = 0;

        foreach ($codes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        return 'K' . str_pad((string) ($maxNum + 1), 2, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    private function scaleLabelsByValue(): array
    {
        $map = [];
        foreach (SkalaKeyakinan::all() as $skala) {
            $map[number_format((float) $skala->nilai_cf, 2, '.', '')] = $skala->label;
        }

        return $map;
    }

    /**
     * @param  array<int, array<string, mixed>>  $hasilList
     */
    private function buildConclusion(array $hasilList, bool $isTied): string
    {
        $top = $hasilList[0];
        /** @var Gangguan $topGangguan */
        $topGangguan = $top['gangguan'];
        $topPct = number_format($top['persentase'], 2, '.', '') . '%';

        $others = array_slice($hasilList, 1);
        $otherParts = [];
        foreach ($others as $other) {
            /** @var Gangguan $otherGangguan */
            $otherGangguan = $other['gangguan'];
            $pct = number_format($other['persentase'], 2, '.', '') . '%';
            $otherParts[] = "{$otherGangguan->nama} sebesar {$pct} ({$other['tingkat_risiko']})";
        }

        $prefix = $isTied
            ? "KESIMPULAN DETEKSI DINI: Terdapat risiko setara pada {$topGangguan->nama} dengan tingkat keyakinan {$topPct} ({$top['tingkat_risiko']})"
            : "KESIMPULAN DETEKSI DINI: Indikasi utama mengarah pada {$topGangguan->nama} dengan tingkat keyakinan {$topPct} ({$top['tingkat_risiko']})";

        if (count($otherParts) > 0) {
            $prefix .= ', sedangkan indikasi ' . implode(', ', $otherParts) . '.';
        } else {
            $prefix .= '.';
        }

        return "{$prefix} Rekomendasi: {$topGangguan->saran_penanganan}";
    }
}
