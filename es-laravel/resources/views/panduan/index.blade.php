@extends('layouts.app')

@section('title', 'Panduan Metode Certainty Factor — ErgoPakar WFH')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">Panduan Metode Certainty Factor &amp; Interpretasi Risiko</h1>
            <p class="mt-1 text-sm text-[#48575B] max-w-[72ch]">
                Rujukan skala keyakinan pengguna, ambang tingkat risiko deteksi dini CTS &amp; LBP, serta tahapan matematis perhitungan Certainty Factor.
            </p>
        </div>
        <a href="{{ route('diagnosa.index') }}" class="btn-primary">Mulai Diagnosa Sekarang</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Skala Keyakinan User -->
        <section class="clinical-panel overflow-hidden">
            <div class="px-5 py-4 bg-[#F3EFE6] border-b border-[#E4E0D5]">
                <h2 class="text-base font-bold text-[#1A2228]">Skala Keyakinan Pengguna (CF_user)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF8F3] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-2.5 px-4 font-semibold">No</th>
                            <th class="py-2.5 px-4 font-semibold">Pilihan Jawaban</th>
                            <th class="py-2.5 px-4 font-semibold text-right">Nilai CF</th>
                            <th class="py-2.5 px-4 font-semibold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($skalaList as $skala)
                            <tr>
                                <td class="py-2.5 px-4 font-mono tabular-nums text-xs text-[#48575B]">{{ $skala->urutan }}</td>
                                <td class="py-2.5 px-4 font-semibold text-[#1A2228]">{{ $skala->label }}</td>
                                <td class="py-2.5 px-4 text-right font-mono tabular-nums font-bold text-[#0F5C5E]">{{ number_format($skala->nilai_cf, 1) }}</td>
                                <td class="py-2.5 px-4 text-xs text-[#48575B]">{{ $skala->keterangan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Interpretasi Tingkat Risiko -->
        <section class="clinical-panel overflow-hidden">
            <div class="px-5 py-4 bg-[#F3EFE6] border-b border-[#E4E0D5]">
                <h2 class="text-base font-bold text-[#1A2228]">Interpretasi Tingkat Risiko Deteksi Dini</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF8F3] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                            <th class="py-2.5 px-4 font-semibold">Rentang Persentase</th>
                            <th class="py-2.5 px-4 font-semibold">Tingkat Risiko</th>
                            <th class="py-2.5 px-4 font-semibold">Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3]">
                        @foreach ($riskTiers as $tier)
                            <tr>
                                <td class="py-2.5 px-4 font-mono tabular-nums text-xs font-semibold">{{ $tier['rentang'] }}</td>
                                <td class="py-2.5 px-4"><x-risk-badge :risk="$tier['tingkat']" /></td>
                                <td class="py-2.5 px-4 text-xs text-[#1A2228]">{{ $tier['tindak_lanjut'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Rumus Matematis -->
    <section class="clinical-panel overflow-hidden">
        <div class="px-5 py-4 bg-[#F3EFE6] border-b border-[#E4E0D5]">
            <h2 class="text-base font-bold text-[#1A2228]">Ringkasan Langkah &amp; Rumus Matematis Certainty Factor</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FAF8F3] border-b border-[#E4E0D5] text-xs uppercase tracking-wider text-[#48575B]">
                        <th class="py-3 px-4 font-semibold">Tahap</th>
                        <th class="py-3 px-4 font-semibold">Nama Langkah</th>
                        <th class="py-3 px-4 font-semibold">Rumus Matematis</th>
                        <th class="py-3 px-4 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE3]">
                    @foreach ($formulas as $f)
                        <tr>
                            <td class="py-3 px-4 font-mono tabular-nums text-xs font-bold text-[#0F3D3E]">{{ $f['tahap'] }}</td>
                            <td class="py-3 px-4 font-semibold text-[#1A2228]">{{ $f['nama'] }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-[#0F5C5E] whitespace-nowrap">{{ $f['rumus'] }}</td>
                            <td class="py-3 px-4 text-xs text-[#48575B]">{{ $f['keterangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
