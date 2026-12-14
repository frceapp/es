<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;
use App\Support\CodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GangguanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = Gangguan::query()->withCount('aturan')->orderBy('kode');

        if ($search !== '') {
            $term = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(kode) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(nama) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(deskripsi_klinis) LIKE ?', [$term]);
            });
        }

        $gangguanList = $query->get();

        return view('gangguan.index', compact('gangguanList', 'search'));
    }

    public function create(): View
    {
        $suggestedCode = CodeGenerator::next(Gangguan::class, 'kode', 'P');

        return view('gangguan.form', [
            'gangguan' => new Gangguan(['kode' => $suggestedCode, 'aktif' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $gangguan = Gangguan::create($validated);

        return redirect()
            ->route('gangguan.index')
            ->with('status', "Gangguan {$gangguan->kode} ({$gangguan->nama}) berhasil ditambahkan.");
    }

    public function edit(Gangguan $gangguan): View
    {
        return view('gangguan.form', [
            'gangguan' => $gangguan,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Gangguan $gangguan): RedirectResponse
    {
        $validated = $this->validatePayload($request, $gangguan);
        $gangguan->update($validated);

        return redirect()
            ->route('gangguan.index')
            ->with('status', "Gangguan {$gangguan->kode} ({$gangguan->nama}) berhasil diperbarui.");
    }

    public function destroy(Gangguan $gangguan): RedirectResponse
    {
        $label = "{$gangguan->kode} ({$gangguan->nama})";
        $gangguan->delete();

        return redirect()
            ->route('gangguan.index')
            ->with('status', "Gangguan {$label} beserta aturan terkait telah dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Gangguan $existing = null): array
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('gangguan', 'kode')->ignore($existing?->id)],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi_klinis' => ['required', 'string'],
            'saran_penanganan' => ['required', 'string'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'kode.required' => 'Kode gangguan wajib diisi (contoh: P01, P03).',
            'kode.unique' => 'Kode gangguan sudah terdaftar. Gunakan kode unik lainnya.',
            'nama.required' => 'Nama gangguan muskuloskeletal wajib diisi.',
            'deskripsi_klinis.required' => 'Deskripsi klinis wajib diisi.',
            'saran_penanganan.required' => 'Saran penanganan awal wajib diisi.',
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
