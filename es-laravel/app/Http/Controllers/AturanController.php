<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Services\CertaintyFactorService;
use App\Support\CodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AturanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $gangguanId = $request->query('gangguan_id');

        $query = Aturan::query()
            ->with(['gangguan', 'gejala'])
            ->orderBy('gangguan_id')
            ->orderBy('urutan')
            ->orderBy('kode');

        if ($gangguanId) {
            $query->where('gangguan_id', (int) $gangguanId);
        }

        if ($search !== '') {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(kode) LIKE ?', [$term])
                    ->orWhereHas('gejala', fn ($gq) => $gq->whereRaw('LOWER(kode) LIKE ?', [$term])->orWhereRaw('LOWER(deskripsi) LIKE ?', [$term]))
                    ->orWhereHas('gangguan', fn ($dq) => $dq->whereRaw('LOWER(kode) LIKE ?', [$term])->orWhereRaw('LOWER(nama) LIKE ?', [$term]));
            });
        }

        $aturanList = $query->paginate(16)->withQueryString();
        $gangguanOptions = Gangguan::query()->orderBy('kode')->get();

        return view('aturan.index', compact('aturanList', 'gangguanOptions', 'search', 'gangguanId'));
    }

    public function create(): View
    {
        $suggestedCode = CodeGenerator::next(Aturan::class, 'kode', 'R');
        $nextOrder = ((int) Aturan::query()->max('urutan')) + 1;

        return view('aturan.form', [
            'aturan' => new Aturan([
                'kode' => $suggestedCode,
                'urutan' => $nextOrder,
                'bobot_mb' => 0.70,
                'bobot_md' => 0.15,
                'aktif' => true,
            ]),
            'gangguanOptions' => Gangguan::query()->orderBy('kode')->get(),
            'gejalaOptions' => Gejala::query()->orderBy('urutan')->orderBy('kode')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $aturan = Aturan::create($validated);

        return redirect()
            ->route('aturan.index')
            ->with('status', "Aturan {$aturan->kode} (CF_pakar = " . number_format($aturan->nilai_cf_pakar, 2) . ') berhasil ditambahkan.');
    }

    public function edit(Aturan $aturan): View
    {
        return view('aturan.form', [
            'aturan' => $aturan,
            'gangguanOptions' => Gangguan::query()->orderBy('kode')->get(),
            'gejalaOptions' => Gejala::query()->orderBy('urutan')->orderBy('kode')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Aturan $aturan): RedirectResponse
    {
        $validated = $this->validatePayload($request, $aturan);
        $aturan->update($validated);

        return redirect()
            ->route('aturan.index')
            ->with('status', "Aturan {$aturan->kode} berhasil diperbarui (CF_pakar = " . number_format($aturan->nilai_cf_pakar, 2) . ').');
    }

    public function destroy(Aturan $aturan): RedirectResponse
    {
        $kode = $aturan->kode;
        $aturan->delete();

        return redirect()
            ->route('aturan.index')
            ->with('status', "Aturan {$kode} telah dihapus dari basis pengetahuan.");
    }

    public function recalculate(CertaintyFactorService $cfService): RedirectResponse
    {
        $total = $cfService->recalculateAll();

        return redirect()
            ->route('aturan.index')
            ->with('status', "Berhasil menghitung ulang {$total} riwayat konsultasi sesuai basis aturan terbaru.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Aturan $existing = null): array
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('aturan', 'kode')->ignore($existing?->id)],
            'gangguan_id' => ['required', 'exists:gangguan,id'],
            'gejala_id' => [
                'required',
                'exists:gejala,id',
                Rule::unique('aturan', 'gejala_id')
                    ->where(fn ($query) => $query->where('gangguan_id', $request->input('gangguan_id')))
                    ->ignore($existing?->id),
            ],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
            'bobot_mb' => ['required', 'numeric', 'min:0', 'max:1'],
            'bobot_md' => ['required', 'numeric', 'min:0', 'max:1'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'kode.required' => 'Kode aturan wajib diisi (contoh: R01, R17).',
            'kode.unique' => 'Kode aturan sudah dipakai. Gunakan kode yang berbeda.',
            'gangguan_id.required' => 'Pilih gangguan tujuan (THEN).',
            'gejala_id.required' => 'Pilih gejala pemicu (IF).',
            'gejala_id.unique' => 'Kombinasi gangguan dan gejala tersebut sudah memiliki aturan.',
            'bobot_mb.min' => 'Nilai MB (Measure of Belief) minimal 0.00.',
            'bobot_mb.max' => 'Nilai MB (Measure of Belief) maksimal 1.00.',
            'bobot_md.min' => 'Nilai MD (Measure of Disbelief) minimal 0.00.',
            'bobot_md.max' => 'Nilai MD (Measure of Disbelief) maksimal 1.00.',
        ]);

        $mb = (float) $data['bobot_mb'];
        $md = (float) $data['bobot_md'];
        $data['kode'] = strtoupper(trim($data['kode']));
        $data['nilai_cf_pakar'] = round($mb - $md, 4);
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
