@extends('layouts.app')

@section('title', 'Data Gangguan Muskuloskeletal — ErgoPakar WFH')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">Data Gangguan Muskuloskeletal (Hipotesis)</h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Kelola daftar penyakit atau gangguan ergonomi beserta deskripsi klinis dan saran penanganan awal.
            </p>
        </div>
        <a href="{{ route('gangguan.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Gangguan
        </a>
    </div>

    <form method="GET" action="{{ route('gangguan.index') }}" class="clinical-panel p-4 flex flex-col sm:flex-row sm:items-end gap-3">
        <div class="flex-1">
            <label for="q" class="block text-xs font-semibold text-[#1A2228] mb-1">Cari Kode atau Nama Gangguan</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Contoh: P01, Carpal Tunnel, Low Back..." class="clinical-input text-sm">
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="btn-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('gangguan.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="clinical-panel overflow-hidden">
        @if ($gangguanList->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-[#1A2228]">Belum ada data gangguan yang cocok</p>
                <p class="mt-1 text-sm text-[#48575B]">Tambahkan gangguan baru atau ubah kata kunci pencarian Anda.</p>
                <div class="mt-4 flex justify-center gap-2">
                    @if ($search !== '')
                        <a href="{{ route('gangguan.index') }}" class="btn-secondary">Reset Pencarian</a>
                    @endif
                    <a href="{{ route('gangguan.create') }}" class="btn-primary">Tambah Gangguan</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F3EFE6] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-3 px-4 font-semibold">Kode</th>
                            <th class="py-3 px-4 font-semibold">Nama Gangguan &amp; Deskripsi Klinis</th>
                            <th class="py-3 px-4 font-semibold">Saran Penanganan Awal</th>
                            <th class="py-3 px-4 font-semibold text-center">Aturan</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($gangguanList as $item)
                            <tr class="hover:bg-[#FAF8F3]">
                                <td class="py-3.5 px-4 align-top">
                                    <span class="code-badge">{{ $item->kode }}</span>
                                </td>
                                <td class="py-3.5 px-4 align-top max-w-md">
                                    <div class="font-bold text-[#1A2228]">{{ $item->nama }}</div>
                                    <p class="mt-1 text-xs text-[#48575B] leading-relaxed">{{ $item->deskripsi_klinis }}</p>
                                </td>
                                <td class="py-3.5 px-4 align-top max-w-md">
                                    <p class="text-xs text-[#1A2228] leading-relaxed">{{ $item->saran_penanganan }}</p>
                                </td>
                                <td class="py-3.5 px-4 align-top text-center">
                                    <a href="{{ route('aturan.index', ['gangguan_id' => $item->id]) }}"
                                       class="font-mono tabular-nums text-xs font-semibold text-[#0F5C5E] underline">
                                        {{ $item->aturan_count }} aturan
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 align-top text-center">
                                    @if ($item->aktif)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#ECFDF5] text-[#166534] border-[#A7F3D0]">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('gangguan.edit', $item) }}" class="btn-secondary py-1.5 px-2.5 text-xs">Ubah</a>
                                        <form action="{{ route('gangguan.destroy', $item) }}" method="POST"
                                            data-confirm-delete="Hapus gangguan {{ $item->kode }} ({{ $item->nama }})? Seluruh {{ $item->aturan_count }} aturan CF yang terkait juga akan terhapus.">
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
        @endif
    </div>
</div>
@endsection
