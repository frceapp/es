<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Support\CodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GejalaController extends Controller
{
    private const DEFAULT_CATEGORIES = [
        'Khas CTS',
        'Faktor Ergonomi CTS',
        'Khas LBP',
        'Faktor Ergonomi LBP',
        'Faktor Risiko Bersama',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = Gejala::query()->withCount('aturan')->orderBy('urutan')->orderBy('kode');

        if ($search !== '') {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(kode) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(deskripsi) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$term]);
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $gejalaList = $query->paginate(14)->withQueryString();
        $kategoriOptions = Gejala::query()->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('gejala.index', compact('gejalaList', 'kategoriOptions', 'search', 'kategori'));
    }

    public function create(): View
    {
        $suggestedCode = CodeGenerator::next(Gejala::class, 'kode', 'G');
        $nextOrder = ((int) Gejala::query()->max('urutan')) + 1;

        return view('gejala.form', [
            'gejala' => new Gejala(['kode' => $suggestedCode, 'urutan' => $nextOrder, 'aktif' => true]),
            'categories' => self::DEFAULT_CATEGORIES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $gejala = Gejala::create($validated);

        return redirect()
            ->route('gejala.index')
            ->with('status', "Gejala {$gejala->kode} berhasil ditambahkan.");
    }

    public function edit(Gejala $gejala): View
    {
        return view('gejala.form', [
            'gejala' => $gejala,
            'categories' => self::DEFAULT_CATEGORIES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Gejala $gejala): RedirectResponse
    {
        $validated = $this->validatePayload($request, $gejala);
        $gejala->update($validated);

        return redirect()
            ->route('gejala.index')
            ->with('status', "Gejala {$gejala->kode} berhasil diperbarui.");
    }

    public function destroy(Gejala $gejala): RedirectResponse
    {
        $kode = $gejala->kode;
        $gejala->delete();

        return redirect()
            ->route('gejala.index')
            ->with('status', "Gejala {$kode} beserta keterkaitan aturannya telah dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Gejala $existing = null): array
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('gejala', 'kode')->ignore($existing?->id)],
            'deskripsi' => ['required', 'string', 'max:500'],
            'kategori' => ['required', 'string', 'max:80'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'kode.required' => 'Kode gejala wajib diisi (contoh: G01, G15).',
            'kode.unique' => 'Kode gejala sudah digunakan. Gunakan kode yang berbeda.',
            'deskripsi.required' => 'Deskripsi gejala / faktor risiko wajib diisi.',
            'kategori.required' => 'Kategori gejala wajib dipilih.',
            'urutan.required' => 'Nomor urutan tampil wajib diisi.',
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
