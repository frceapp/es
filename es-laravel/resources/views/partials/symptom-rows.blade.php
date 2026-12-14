@props([
    'gejalaList',
    'skalaList',
    'existingAnswers' => [],
    'stepPrefix' => '',
])

@php
    $categories = $gejalaList->pluck('kategori')->unique()->values();
@endphp

<div class="clinical-panel p-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h2 class="text-base font-bold text-[#1A2228]">
                {{ $stepPrefix }}Penilaian Gejala &amp; Faktor Risiko Ergonomi ({{ $gejalaList->count() }} Item)
            </h2>
            <p class="text-sm text-[#48575B] mt-0.5">
                Pilih tingkat keyakinan sesuai kondisi yang Anda rasakan saat bekerja dari rumah.
            </p>
        </div>
        <div class="w-full sm:w-64">
            <label for="symptom-filter-input" class="sr-only">Cari gejala</label>
            <input id="symptom-filter-input" type="search" placeholder="Cari kode / gejala..."
                class="clinical-input text-sm">
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-1.5 py-3 border-b border-[#EFECE3]" role="tablist" aria-label="Filter kategori gejala">
        <button type="button" role="tab" aria-selected="true" data-category-tab="all"
            class="cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#0F5C5E] text-white border border-[#0F5C5E]">
            Semua ({{ $gejalaList->count() }})
        </button>
        @foreach ($categories as $cat)
            <button type="button" role="tab" aria-selected="false" data-category-tab="{{ $cat }}"
                class="cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#FAF8F3] text-[#1A2228] border border-[#CCC6B6] hover:bg-[#EFECE3]">
                {{ $cat }} ({{ $gejalaList->where('kategori', $cat)->count() }})
            </button>
        @endforeach
    </div>

    @if ($gejalaList->isEmpty())
        <div class="py-10 text-center text-sm text-[#48575B]">
            Belum ada gejala aktif pada basis pengetahuan.
            <a href="{{ route('gejala.create') }}" class="font-semibold text-[#0F5C5E] underline ml-1">Tambah gejala sekarang</a>.
        </div>
    @else
        <div id="symptom-list" class="divide-y divide-[#EFECE3]">
            @foreach ($gejalaList as $gejala)
                @php
                    $selectedVal = old('jawaban.' . $gejala->id, $existingAnswers[$gejala->id] ?? 0.0);
                    $selectedKey = number_format((float) $selectedVal, 2, '.', '');
                @endphp
                <div class="symptom-row py-4 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3"
                    data-gejala-id="{{ $gejala->id }}"
                    data-kode="{{ $gejala->kode }}"
                    data-kategori="{{ $gejala->kategori }}"
                    data-search="{{ mb_strtolower($gejala->kode . ' ' . $gejala->deskripsi . ' ' . $gejala->kategori) }}">
                    <div class="min-w-0 max-w-[68ch]">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="code-badge">{{ $gejala->kode }}</span>
                            <x-category-badge :kategori="$gejala->kategori" />
                        </div>
                        <p class="text-[0.9375rem] font-medium text-[#1A2228] leading-snug">
                            {{ $gejala->deskripsi }}
                        </p>
                    </div>

                    <fieldset class="shrink-0">
                        <legend class="sr-only">Tingkat keyakinan untuk {{ $gejala->kode }}</legend>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($skalaList as $skala)
                                @php
                                    $valFormatted = number_format((float) $skala->nilai_cf, 2, '.', '');
                                    $radioId = "g_{$gejala->id}_s_{$skala->id}";
                                    $shortLabel = match ($skala->label) {
                                        'Tidak Tahu / Ragu' => 'Ragu',
                                        'Sedikit Yakin' => 'Sedikit',
                                        'Cukup Yakin' => 'Cukup',
                                        'Sangat Yakin' => 'Sangat Yakin',
                                        default => $skala->label,
                                    };
                                @endphp
                                <div class="scale-pill relative">
                                    <input type="radio"
                                        id="{{ $radioId }}"
                                        name="jawaban[{{ $gejala->id }}]"
                                        value="{{ $valFormatted }}"
                                        data-gejala-input="{{ $gejala->id }}"
                                        data-kode="{{ $gejala->kode }}"
                                        {{ $selectedKey === $valFormatted ? 'checked' : '' }}>
                                    <label for="{{ $radioId }}" title="{{ $skala->label }} ({{ $skala->keterangan }})">
                                        <span class="font-semibold">{{ $shortLabel }}</span>
                                        <span class="scale-num font-mono tabular-nums text-[11px] text-[#48575B]">{{ number_format((float) $skala->nilai_cf, 1) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </fieldset>
                </div>
            @endforeach
        </div>
        <div id="symptom-empty-filter" class="hidden py-10 text-center text-sm text-[#48575B]">
            Tidak ada gejala yang cocok dengan kata kunci atau kategori tersebut.
        </div>
    @endif
</div>
