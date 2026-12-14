@extends('layouts.app')

@section('title', 'Basis Aturan CF (Rule Base) — ErgoPakar WFH')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">Basis Aturan Produksi (IF–THEN) &amp; Bobot Pakar</h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Kelola aturan relasi antara gejala dan gangguan beserta nilai Measure of Belief (MB) dan Measure of Disbelief (MD).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('aturan.recalculate') }}" method="POST" data-loading-submit>
                @csrf
                <button type="submit" data-loading-text="Menghitung Ulang..." class="btn-secondary"
                    title="Perbarui hasil perhitungan pada semua riwayat konsultasi sesuai aturan terbaru">
                    Sinkronkan Riwayat Konsultasi
                </button>
            </form>
            <a href="{{ route('aturan.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Aturan
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('aturan.index') }}" class="clinical-panel p-4 flex flex-col md:flex-row md:items-end gap-3">
        <div class="flex-1">
            <label for="q" class="block text-xs font-semibold text-[#1A2228] mb-1">Cari Kode Aturan atau Gejala</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Contoh: R01, G01, kesemutan..." class="clinical-input text-sm">
        </div>
        <div class="w-full md:w-64">
            <label for="gangguan_id" class="block text-xs font-semibold text-[#1A2228] mb-1">Filter Gangguan (THEN)</label>
            <select id="gangguan_id" name="gangguan_id" class="clinical-input text-sm">
                <option value="">Semua Gangguan</option>
                @foreach ($gangguanOptions as $g)
                    <option value="{{ $g->id }}" {{ (string) $gangguanId === (string) $g->id ? 'selected' : '' }}>
                        {{ $g->kode }} — {{ $g->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="btn-primary">Terapkan</button>
            @if ($search !== '' || $gangguanId)
                <a href="{{ route('aturan.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="clinical-panel overflow-hidden">
        @if ($aturanList->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-[#1A2228]">Belum ada aturan yang cocok</p>
                <p class="mt-1 text-sm text-[#48575B]">Tambahkan aturan IF-THEN baru atau reset filter pencarian Anda.</p>
                <div class="mt-4 flex justify-center gap-2">
                    @if ($search !== '' || $gangguanId)
                        <a href="{{ route('aturan.index') }}" class="btn-secondary">Tampilkan Semua</a>
                    @endif
                    <a href="{{ route('aturan.create') }}" class="btn-primary">Tambah Aturan</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F3EFE6] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-3 px-4 font-semibold">Rule</th>
                            <th class="py-3 px-4 font-semibold">Urut</th>
                            <th class="py-3 px-4 font-semibold">Aturan Produksi (IF Gejala → THEN Gangguan)</th>
                            <th class="py-3 px-4 font-semibold text-right">MB</th>
                            <th class="py-3 px-4 font-semibold text-right">MD</th>
                            <th class="py-3 px-4 font-semibold text-right">CF_pakar</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($aturanList as $rule)
                            <tr class="hover:bg-[#FAF8F3]">
                                <td class="py-3.5 px-4 align-top"><span class="code-badge">{{ $rule->kode }}</span></td>
                                <td class="py-3.5 px-4 align-top font-mono tabular-nums text-xs text-[#48575B]">{{ $rule->urutan }}</td>
                                <td class="py-3.5 px-4 align-top max-w-xl">
                                    <div class="text-xs font-semibold text-[#0F5C5E]">
                                        IF <span class="font-mono">{{ $rule->gejala?->kode }}</span> → THEN <span class="font-mono">{{ $rule->gangguan?->kode }}</span> ({{ $rule->gangguan?->nama }})
                                    </div>
                                    <div class="mt-1 text-sm text-[#1A2228]">{{ $rule->gejala?->deskripsi }}</div>
                                </td>
                                <td class="py-3.5 px-4 align-top text-right font-mono tabular-nums">{{ number_format($rule->bobot_mb, 2) }}</td>
                                <td class="py-3.5 px-4 align-top text-right font-mono tabular-nums">{{ number_format($rule->bobot_md, 2) }}</td>
                                <td class="py-3.5 px-4 align-top text-right font-mono tabular-nums font-bold text-[#0F3D3E]">
                                    {{ number_format($rule->nilai_cf_pakar, 2) }}
                                </td>
                                <td class="py-3.5 px-4 align-top text-center">
                                    @if ($rule->aktif)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#ECFDF5] text-[#166534] border-[#A7F3D0]">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('aturan.edit', $rule) }}" class="btn-secondary py-1.5 px-2.5 text-xs">Ubah</a>
                                        <form action="{{ route('aturan.destroy', $rule) }}" method="POST"
                                            data-confirm-delete="Hapus aturan {{ $rule->kode }} ({{ $rule->gejala?->kode }} → {{ $rule->gangguan?->kode }})?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger-ghost">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($aturanList->hasPages())
                <div class="px-4 py-3 border-t border-[#E4E0D5] bg-[#FAF8F3]">
                    {{ $aturanList->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
