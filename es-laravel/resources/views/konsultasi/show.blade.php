@extends('layouts.app')

@section('title', "Hasil Diagnosa {$konsultasi->kode_kasus} — ErgoPakar WFH")

@section('content')
<div class="space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                Laporan Diagnosa: {{ $konsultasi->nama_pekerja }}
            </h1>
            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                <span class="code-badge">{{ $konsultasi->kode_kasus }}</span>
                <x-risk-badge :risk="$konsultasi->tingkat_risiko_dominan" />
                <span class="text-sm text-[#48575B]">
                    {{ $konsultasi->peran_pekerjaan ?: 'Pekerja WFH' }}
                    @if ($konsultasi->durasi_wfh_jam)
                        · Durasi kerja <span class="font-mono tabular-nums">{{ number_format($konsultasi->durasi_wfh_jam, 1) }}</span> jam/hari
                    @endif
                    · {{ $konsultasi->tanggal_konsultasi?->translatedFormat('d M Y, H:i') }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 no-print">
            <a href="{{ route('konsultasi.index') }}" class="btn-secondary">Kembali ke Riwayat</a>
            <button type="button" onclick="window.print()" class="btn-secondary">Cetak Laporan</button>
            <a href="{{ route('konsultasi.edit', $konsultasi) }}" class="btn-secondary">Ubah Jawaban</a>
            <form action="{{ route('konsultasi.destroy', $konsultasi) }}" method="POST"
                data-confirm-delete="Hapus konsultasi {{ $konsultasi->kode_kasus }} secara permanen?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger-ghost py-2 px-3">Hapus</button>
            </form>
        </div>
    </div>

    <!-- Verdict & Conclusion -->
    <section class="clinical-panel p-5 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#1A2228]">Kesimpulan Deteksi Dini</h2>
                <p class="mt-1 text-sm text-[#1A2228] leading-relaxed max-w-[75ch]">
                    {{ $konsultasi->kesimpulan }}
                </p>
            </div>
            @if ($konsultasi->gangguanDominan)
                <div class="shrink-0 rounded-lg border border-[#E4E0D5] bg-[#FAF8F3] px-5 py-3 text-right">
                    <div class="text-xs font-semibold text-[#48575B]">Keyakinan Dominan ({{ $konsultasi->gangguanDominan->kode }})</div>
                    <div class="font-mono tabular-nums text-3xl font-bold text-[#0F3D3E]">
                        {{ number_format($konsultasi->persentase_dominan, 2) }}%
                    </div>
                    <div class="font-mono tabular-nums text-xs text-[#48575B]">
                        CF = {{ number_format($konsultasi->cf_dominan, 6) }}
                    </div>
                </div>
            @endif
        </div>

        @if ($konsultasi->catatan_keluhan)
            <div class="rounded-md border border-[#E4E0D5] bg-[#FAF8F3] px-4 py-2.5 text-sm text-[#48575B]">
                <strong class="text-[#1A2228]">Catatan Pekerja:</strong> {{ $konsultasi->catatan_keluhan }}
            </div>
        @endif

        <!-- Disorder Comparison Cards + Calibration Bars -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            @foreach ($konsultasi->hasil as $hasil)
                @php
                    $barColor = match ($hasil->tingkat_risiko) {
                        'Risiko Sangat Tinggi' => '#B91C1C',
                        'Risiko Tinggi' => '#C2410C',
                        'Risiko Sedang' => '#B45309',
                        'Risiko Rendah' => '#15803D',
                        default => '#64748B',
                    };
                @endphp
                <div class="rounded-lg border border-[#E4E0D5] bg-[#FAF8F3] p-4">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="code-badge">{{ $hasil->gangguan->kode }}</span>
                                <span class="font-bold text-sm text-[#1A2228]">{{ $hasil->gangguan->nama }}</span>
                            </div>
                            <div class="mt-1 text-xs font-semibold text-[#0F5C5E]">{{ $hasil->status_diagnosa }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-mono tabular-nums text-lg font-bold text-[#1A2228]">{{ number_format($hasil->persentase, 2) }}%</div>
                            <x-risk-badge :risk="$hasil->tingkat_risiko" />
                        </div>
                    </div>

                    <div class="cf-calibration-track" aria-hidden="true">
                        <div class="cf-calibration-tick" style="left: 40%;"></div>
                        <div class="cf-calibration-tick" style="left: 70%;"></div>
                        <div class="cf-calibration-tick" style="left: 85%;"></div>
                        <div class="cf-calibration-fill" style="width: {{ min(100, max(0, $hasil->persentase)) }}%; background-color: {{ $barColor }};"></div>
                    </div>

                    <div class="mt-2 flex justify-between text-xs text-[#48575B] font-mono tabular-nums">
                        <span>CF Akhir: {{ number_format($hasil->nilai_cf_akhir, 8) }}</span>
                        <span>Ambang: 40% · 70% · 85%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Step-by-Step CF Iteration Breakdown -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#1A2228]">Rincian Perhitungan Certainty Factor (Step-by-Step)</h2>
            <span class="text-xs text-[#48575B]">Rumus: CF_pakar = MB - MD · CF_i = CF_pakar × CF_user</span>
        </div>

        @foreach ($konsultasi->hasil as $hasil)
            @php
                $steps = $iterasiByGangguan->get($hasil->gangguan_id, collect());
            @endphp
            <details class="clinical-panel overflow-hidden" {{ $loop->first ? 'open' : '' }}>
                <summary class="px-5 py-4 cursor-pointer flex flex-wrap items-center justify-between gap-3 bg-[#F3EFE6] hover:bg-[#EAE4D7] select-none">
                    <div class="flex items-center gap-2.5">
                        <span class="code-badge">{{ $hasil->gangguan->kode }}</span>
                        <span class="font-bold text-sm text-[#1A2228]">{{ $hasil->gangguan->nama }}</span>
                        <span class="text-xs text-[#48575B]">({{ $steps->count() }} iterasi aturan)</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono tabular-nums text-sm font-bold text-[#0F3D3E]">
                            CF Akhir: {{ number_format($hasil->nilai_cf_akhir, 6) }} ({{ number_format($hasil->persentase, 2) }}%)
                        </span>
                        <x-risk-badge :risk="$hasil->tingkat_risiko" />
                    </div>
                </summary>

                <div class="overflow-x-auto border-t border-[#E4E0D5]">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#FAF8F3] border-b border-[#E4E0D5] text-[#48575B] uppercase tracking-wider">
                                <th class="py-2.5 px-3 font-semibold">Ke-</th>
                                <th class="py-2.5 px-3 font-semibold">Rule</th>
                                <th class="py-2.5 px-3 font-semibold">Gejala</th>
                                <th class="py-2.5 px-3 font-semibold text-right">MB</th>
                                <th class="py-2.5 px-3 font-semibold text-right">MD</th>
                                <th class="py-2.5 px-3 font-semibold text-right">CF_pakar</th>
                                <th class="py-2.5 px-3 font-semibold text-right">CF_user</th>
                                <th class="py-2.5 px-3 font-semibold text-right">CF_gejala</th>
                                <th class="py-2.5 px-3 font-semibold text-right">CF_old</th>
                                <th class="py-2.5 px-3 font-semibold text-right">CF_combine</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE3]">
                            @foreach ($steps as $step)
                                <tr class="{{ $step->cf_user > 0 ? 'bg-white' : 'bg-[#FAF8F3]/60 text-[#48575B]' }}">
                                    <td class="py-2.5 px-3 font-mono tabular-nums">{{ $step->iterasi_ke }}</td>
                                    <td class="py-2.5 px-3 font-mono font-semibold text-[#0F3D3E]">{{ $step->kode_aturan }}</td>
                                    <td class="py-2.5 px-3 min-w-[240px]">
                                        <span class="font-mono font-semibold mr-1">{{ $step->kode_gejala }}</span>
                                        {{ $step->deskripsi_gejala }}
                                    </td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right">{{ number_format($step->bobot_mb, 2) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right">{{ number_format($step->bobot_md, 2) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right font-semibold">{{ number_format($step->cf_pakar, 2) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right">{{ number_format($step->cf_user, 2) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right">{{ number_format($step->cf_gejala, 4) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right">{{ number_format($step->cf_old, 6) }}</td>
                                    <td class="py-2.5 px-3 font-mono tabular-nums text-right font-bold text-[#0F5C5E]">{{ number_format($step->cf_combine, 6) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endforeach
    </section>

    <!-- User Symptom Answers Summary -->
    <section class="clinical-panel overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E0D5] bg-[#F3EFE6]">
            <h2 class="text-base font-bold text-[#1A2228]">Rekaman Jawaban Gejala Pengguna ({{ $konsultasi->jawaban->count() }} Item)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FAF8F3] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                        <th class="py-2.5 px-4 font-semibold">Kode</th>
                        <th class="py-2.5 px-4 font-semibold">Gejala / Faktor Ergonomi WFH</th>
                        <th class="py-2.5 px-4 font-semibold">Kategori</th>
                        <th class="py-2.5 px-4 font-semibold">Pilihan User</th>
                        <th class="py-2.5 px-4 font-semibold text-right">CF_user</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE3]">
                    @foreach ($konsultasi->jawaban as $jwb)
                        <tr>
                            <td class="py-2.5 px-4"><span class="code-badge">{{ $jwb->gejala?->kode }}</span></td>
                            <td class="py-2.5 px-4">{{ $jwb->gejala?->deskripsi }}</td>
                            <td class="py-2.5 px-4"><x-category-badge :kategori="$jwb->gejala?->kategori ?? ''" /></td>
                            <td class="py-2.5 px-4 font-medium">{{ $jwb->label_jawaban }}</td>
                            <td class="py-2.5 px-4 text-right font-mono tabular-nums font-semibold">{{ number_format($jwb->nilai_cf_user, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
