<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\SkalaKeyakinan;
use App\Services\CertaintyFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KonsultasiController extends Controller
{
    public function __construct(
        private readonly CertaintyFactorService $cfService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $gangguanId = $request->query('gangguan_id');
        $risiko = trim((string) $request->query('risiko', ''));

        $query = Konsultasi::query()
            ->with(['gangguanDominan', 'hasil.gangguan'])
            ->orderByDesc('tanggal_konsultasi')
            ->orderByDesc('id');

        if ($search !== '') {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(kode_kasus) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(nama_pekerja) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(COALESCE(peran_pekerjaan, \'\')) LIKE ?', [$term]);
            });
        }

        if ($gangguanId) {
            $query->where('gangguan_dominan_id', (int) $gangguanId);
        }

        if ($risiko !== '') {
            $query->where('tingkat_risiko_dominan', $risiko);
        }

        $konsultasiList = $query->paginate(10)->withQueryString();
        $allConsultations = Konsultasi::query()->get();

        $summary = [
            'total' => $allConsultations->count(),
            'kritis' => $allConsultations->whereIn('tingkat_risiko_dominan', ['Risiko Tinggi', 'Risiko Sangat Tinggi'])->count(),
            'rata_persen' => $allConsultations->count() > 0 ? round((float) $allConsultations->avg('persentase_dominan'), 1) : 0.0,
        ];

        $gangguanOptions = Gangguan::query()->orderBy('kode')->get();
        $risikoOptions = [
            'Risiko Sangat Tinggi',
            'Risiko Tinggi',
            'Risiko Sedang',
            'Risiko Rendah',
            'Tidak Terindikasi',
        ];

        return view('konsultasi.index', compact(
            'konsultasiList',
            'summary',
            'gangguanOptions',
            'risikoOptions',
            'search',
            'gangguanId',
            'risiko'
        ));
    }

    public function show(Konsultasi $konsultasi): View
    {
        $konsultasi->load([
            'gangguanDominan',
            'jawaban.gejala',
            'hasil.gangguan',
            'iterasi.gangguan',
        ]);

        $iterasiByGangguan = $konsultasi->iterasi->groupBy('gangguan_id');

        return view('konsultasi.show', compact('konsultasi', 'iterasiByGangguan'));
    }

    public function edit(Konsultasi $konsultasi): View
    {
        $konsultasi->load('jawaban');
        $gejalaList = Gejala::query()->where('aktif', true)->orderBy('urutan')->orderBy('kode')->get();
        $skalaList = SkalaKeyakinan::query()->orderBy('urutan')->get();
        $existingAnswers = $konsultasi->jawaban->pluck('nilai_cf_user', 'gejala_id')->all();

        return view('konsultasi.edit', compact('konsultasi', 'gejalaList', 'skalaList', 'existingAnswers'));
    }

    public function update(Request $request, Konsultasi $konsultasi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pekerja' => ['required', 'string', 'max:120'],
            'peran_pekerjaan' => ['nullable', 'string', 'max:120'],
            'durasi_wfh_jam' => ['nullable', 'numeric', 'min:0.5', 'max:24'],
            'catatan_keluhan' => ['nullable', 'string', 'max:1000'],
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['required', 'numeric', 'min:0', 'max:1'],
        ], [
            'nama_pekerja.required' => 'Nama pekerja wajib diisi.',
        ]);

        $answers = [];
        foreach ($validated['jawaban'] as $gejalaId => $nilai) {
            $answers[(int) $gejalaId] = (float) $nilai;
        }

        $this->cfService->persistConsultation([
            'nama_pekerja' => $validated['nama_pekerja'],
            'peran_pekerjaan' => $validated['peran_pekerjaan'] ?? null,
            'durasi_wfh_jam' => $validated['durasi_wfh_jam'] ?? null,
            'catatan_keluhan' => $validated['catatan_keluhan'] ?? null,
        ], $answers, $konsultasi);

        return redirect()
            ->route('konsultasi.show', $konsultasi)
            ->with('status', "Data konsultasi {$konsultasi->kode_kasus} berhasil diperbarui dan dihitung ulang.");
    }

    public function destroy(Konsultasi $konsultasi): RedirectResponse
    {
        $kode = $konsultasi->kode_kasus;
        $konsultasi->delete();

        return redirect()
            ->route('konsultasi.index')
            ->with('status', "Riwayat konsultasi {$kode} telah dihapus.");
    }
}
