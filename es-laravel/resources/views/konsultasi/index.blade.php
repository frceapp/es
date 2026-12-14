@extends('layouts.app')

@section('title', 'Riwayat Konsultasi — ErgoPakar WFH')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">Riwayat Konsultasi &amp; Kasus Uji</h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Kelola catatan diagnosa pekerja WFH, periksa rincian iterasi Certainty Factor, atau perbarui jawaban gejala.
            </p>
        </div>
        <a href="{{ route('diagnosa.index') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Diagnosa Baru
        </a>
    </div>

    <!-- Summary Strip -->
    <div class="clinical-panel px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sm:divide-x sm:divide-[#E4E0D5]">
        <div class="flex items-baseline gap-2.5 sm:pr-4">
            <span class="text-xs font-semibold text-[#48575B]">Total Konsultasi:</span>
            <span class="text-lg font-bold font-mono tabular-nums text-[#1A2228]">{{ $summary['total'] }}</span>
        </div>
        <div class="flex items-baseline gap-2.5 sm:px-4">
            <span class="text-xs font-semibold text-[#48575B]">Risiko Tinggi / Sangat Tinggi:</span>
            <span class="text-lg font-bold font-mono tabular-nums text-[#B91C1C]">{{ $summary['kritis'] }}</span>
        </div>
        <div class="flex items-baseline gap-2.5 sm:pl-4">
            <span class="text-xs font-semibold text-[#48575B]">Rata-rata Keyakinan Dominan:</span>
            <span class="text-lg font-bold font-mono tabular-nums text-[#0F5C5E]">{{ number_format($summary['rata_persen'], 1) }}%</span>
        </div>
    </div>

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('konsultasi.index') }}" class="clinical-panel p-4 flex flex-col md:flex-row md:items-end gap-3">
        <div class="flex-1">
            <label for="q" class="block text-xs font-semibold text-[#1A2228] mb-1">Cari Kode / Nama Pekerja / Peran</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Contoh: K01, Alim, Programmer..." class="clinical-input text-sm">
        </div>
        <div class="w-full md:w-56">
            <label for="gangguan_id" class="block text-xs font-semibold text-[#1A2228] mb-1">Gangguan Dominan</label>
            <select id="gangguan_id" name="gangguan_id" class="clinical-input text-sm">
                <option value="">Semua Gangguan</option>
                @foreach ($gangguanOptions as $g)
                    <option value="{{ $g->id }}" {{ (string) $gangguanId === (string) $g->id ? 'selected' : '' }}>
                        {{ $g->kode }} — {{ $g->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-full md:w-52">
            <label for="risiko" class="block text-xs font-semibold text-[#1A2228] mb-1">Tingkat Risiko</label>
            <select id="risiko" name="risiko" class="clinical-input text-sm">
                <option value="">Semua Tingkat Risiko</option>
                @foreach ($risikoOptions as $opt)
                    <option value="{{ $opt }}" {{ $risiko === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="btn-primary">Terapkan Filter</button>
            @if ($search !== '' || $gangguanId || $risiko !== '')
                <a href="{{ route('konsultasi.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <!-- Data Table -->
    <div class="clinical-panel overflow-hidden">
        @if ($konsultasiList->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-[#1A2228]">Belum ada riwayat konsultasi yang cocok</p>
                <p class="mt-1 text-sm text-[#48575B]">
                    @if ($search !== '' || $gangguanId || $risiko !== '')
                        Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh riwayat.
                    @else
                        Mulai dengan mengisi diagnosa mandiri gejala WFH pertama Anda.
                    @endif
                </p>
                <div class="mt-4 flex justify-center gap-2">
                    @if ($search !== '' || $gangguanId || $risiko !== '')
                        <a href="{{ route('konsultasi.index') }}" class="btn-secondary">Tampilkan Semua</a>
                    @endif
                    <a href="{{ route('diagnosa.index') }}" class="btn-primary">Buat Diagnosa Baru</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F3EFE6] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-3 px-4 font-semibold">Kode</th>
                            <th class="py-3 px-4 font-semibold">Pekerja WFH</th>
                            <th class="py-3 px-4 font-semibold">Perbandingan CF</th>
                            <th class="py-3 px-4 font-semibold">Diagnosa Dominan</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($konsultasiList as $item)
                            <tr class="hover:bg-[#FAF8F3]">
                                <td class="py-3.5 px-4 align-top">
                                    <span class="code-badge">{{ $item->kode_kasus }}</span>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-semibold text-[#1A2228]">{{ $item->nama_pekerja }}</div>
                                    <div class="text-xs text-[#48575B] mt-0.5">
                                        {{ $item->peran_pekerjaan ?: 'Pekerja WFH' }}
                                        @if ($item->durasi_wfh_jam)
                                            · <span class="font-mono tabular-nums">{{ number_format($item->durasi_wfh_jam, 1) }} jam/hari</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($item->hasil as $h)
                                            <span class="inline-flex items-center gap-1.5 rounded border border-[#E4E0D5] bg-[#FAF8F3] px-2 py-0.5 text-xs">
                                                <span class="font-mono font-semibold text-[#0F3D3E]">{{ $h->gangguan->kode }}</span>
                                                <span class="font-mono tabular-nums font-bold text-[#1A2228]">{{ number_format($h->persentase, 2) }}%</span>
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-semibold text-[#1A2228]">
                                        {{ $item->gangguanDominan ? $item->gangguanDominan->nama : 'Tidak Terindikasi' }}
                                    </div>
                                    <div class="mt-1 flex items-center gap-2">
                                        <x-risk-badge :risk="$item->tingkat_risiko_dominan" />
                                        <span class="font-mono tabular-nums text-xs text-[#48575B]">CF {{ number_format($item->cf_dominan, 4) }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 align-top text-xs text-[#48575B] whitespace-nowrap">
                                    {{ $item->tanggal_konsultasi?->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('konsultasi.show', $item) }}" class="btn-secondary py-1.5 px-2.5 text-xs">
                                            Rincian
                                        </a>
                                        <a href="{{ route('konsultasi.edit', $item) }}" class="btn-secondary py-1.5 px-2.5 text-xs">
                                            Ubah
                                        </a>
                                        <form action="{{ route('konsultasi.destroy', $item) }}" method="POST"
                                            data-confirm-delete="Hapus riwayat konsultasi {{ $item->kode_kasus }} ({{ $item->nama_pekerja }}) beserta rincian perhitungannya?">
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

            @if ($konsultasiList->hasPages())
                <div class="px-4 py-3 border-t border-[#E4E0D5] bg-[#FAF8F3]">
                    {{ $konsultasiList->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
