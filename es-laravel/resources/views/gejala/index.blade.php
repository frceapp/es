@extends('layouts.app')

@section('title', 'Gejala & Faktor Ergonomi — ErgoPakar WFH')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">Daftar Gejala &amp; Faktor Risiko WFH</h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Kelola pertanyaan skrining gejala fisik serta faktor ergonomi meja/kursi pekerja WFH.
            </p>
        </div>
        <a href="{{ route('gejala.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Gejala
        </a>
    </div>

    <form method="GET" action="{{ route('gejala.index') }}" class="clinical-panel p-4 flex flex-col md:flex-row md:items-end gap-3">
        <div class="flex-1">
            <label for="q" class="block text-xs font-semibold text-[#1A2228] mb-1">Cari Kode atau Deskripsi Gejala</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Contoh: G01, kesemutan, kursi..." class="clinical-input text-sm">
        </div>
        <div class="w-full md:w-64">
            <label for="kategori" class="block text-xs font-semibold text-[#1A2228] mb-1">Kategori Gejala</label>
            <select id="kategori" name="kategori" class="clinical-input text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriOptions as $kat)
                    <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="btn-primary">Terapkan</button>
            @if ($search !== '' || $kategori !== '')
                <a href="{{ route('gejala.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="clinical-panel overflow-hidden">
        @if ($gejalaList->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-[#1A2228]">Tidak ada gejala yang ditemukan</p>
                <p class="mt-1 text-sm text-[#48575B]">Ubah kata kunci pencarian atau tambahkan gejala baru ke basis pengetahuan.</p>
                <div class="mt-4 flex justify-center gap-2">
                    @if ($search !== '' || $kategori !== '')
                        <a href="{{ route('gejala.index') }}" class="btn-secondary">Tampilkan Semua</a>
                    @endif
                    <a href="{{ route('gejala.create') }}" class="btn-primary">Tambah Gejala</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F3EFE6] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-3 px-4 font-semibold">Urut</th>
                            <th class="py-3 px-4 font-semibold">Kode</th>
                            <th class="py-3 px-4 font-semibold">Deskripsi Gejala / Faktor Risiko</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold text-center">Aturan</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($gejalaList as $item)
                            <tr class="hover:bg-[#FAF8F3]">
                                <td class="py-3.5 px-4 font-mono tabular-nums text-xs text-[#48575B]">{{ $item->urutan }}</td>
                                <td class="py-3.5 px-4"><span class="code-badge">{{ $item->kode }}</span></td>
                                <td class="py-3.5 px-4 font-medium text-[#1A2228] max-w-xl">{{ $item->deskripsi }}</td>
                                <td class="py-3.5 px-4"><x-category-badge :kategori="$item->kategori" /></td>
                                <td class="py-3.5 px-4 text-center font-mono tabular-nums text-xs text-[#0F5C5E]">
                                    {{ $item->aturan_count }} aturan
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($item->aktif)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#ECFDF5] text-[#166534] border-[#A7F3D0]">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('gejala.edit', $item) }}" class="btn-secondary py-1.5 px-2.5 text-xs">Ubah</a>
                                        <form action="{{ route('gejala.destroy', $item) }}" method="POST"
                                            data-confirm-delete="Hapus gejala {{ $item->kode }}? Aturan yang menggunakan gejala ini juga akan terhapus.">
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

            @if ($gejalaList->hasPages())
                <div class="px-4 py-3 border-t border-[#E4E0D5] bg-[#FAF8F3]">
                    {{ $gejalaList->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
