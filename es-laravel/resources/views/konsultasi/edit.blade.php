@extends('layouts.app')

@section('title', "Ubah Konsultasi {$konsultasi->kode_kasus} — ErgoPakar WFH")

@section('content')
<form action="{{ route('konsultasi.update', $konsultasi) }}" method="POST" data-loading-submit class="space-y-6">
    @csrf
    @method('PUT')

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                    Ubah Data &amp; Jawaban Konsultasi
                </h1>
                <span class="code-badge">{{ $konsultasi->kode_kasus }}</span>
            </div>
            <p class="mt-1 text-sm text-[#48575B]">
                Perubahan profil atau jawaban gejala akan menghitung ulang skor Certainty Factor serta jejak iterasi secara otomatis.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('konsultasi.show', $konsultasi) }}" class="btn-secondary">Batal</a>
            <button type="submit" data-loading-text="Menghitung Ulang..." class="btn-primary">
                Simpan Perubahan &amp; Hitung Ulang
            </button>
        </div>
    </div>

    <section class="clinical-panel p-5">
        <h2 class="text-base font-bold text-[#1A2228] mb-3">Profil Pekerja WFH</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="nama_pekerja" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Nama Pekerja <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="nama_pekerja" name="nama_pekerja" type="text" required
                    value="{{ old('nama_pekerja', $konsultasi->nama_pekerja) }}"
                    class="clinical-input @error('nama_pekerja') border-[#B91C1C] @enderror">
                @error('nama_pekerja')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="peran_pekerjaan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Peran / Bidang Pekerjaan
                </label>
                <input id="peran_pekerjaan" name="peran_pekerjaan" type="text"
                    value="{{ old('peran_pekerjaan', $konsultasi->peran_pekerjaan) }}"
                    class="clinical-input @error('peran_pekerjaan') border-[#B91C1C] @enderror">
                @error('peran_pekerjaan')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="durasi_wfh_jam" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Durasi Kerja WFH (Jam/Hari)
                </label>
                <input id="durasi_wfh_jam" name="durasi_wfh_jam" type="number" step="0.5" min="0.5" max="24"
                    value="{{ old('durasi_wfh_jam', $konsultasi->durasi_wfh_jam) }}"
                    class="clinical-input font-mono tabular-nums @error('durasi_wfh_jam') border-[#B91C1C] @enderror">
                @error('durasi_wfh_jam')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="catatan_keluhan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Catatan Keluhan
                </label>
                <input id="catatan_keluhan" name="catatan_keluhan" type="text"
                    value="{{ old('catatan_keluhan', $konsultasi->catatan_keluhan) }}"
                    class="clinical-input @error('catatan_keluhan') border-[#B91C1C] @enderror">
                @error('catatan_keluhan')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    @include('partials.symptom-rows', [
        'gejalaList' => $gejalaList,
        'skalaList' => $skalaList,
        'existingAnswers' => $existingAnswers,
    ])
</form>
@endsection

@push('scripts')
<script>
    (function () {
        let activeCategory = 'all';
        const searchInput = document.getElementById('symptom-filter-input');
        const emptyFilter = document.getElementById('symptom-empty-filter');

        function applyFilter() {
            const term = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;
            document.querySelectorAll('.symptom-row').forEach(function (row) {
                const matchCat = activeCategory === 'all' || row.dataset.kategori === activeCategory;
                const matchTerm = term === '' || row.dataset.search.includes(term);
                const visible = matchCat && matchTerm;
                row.classList.toggle('hidden', !visible);
                if (visible) visibleCount++;
            });
            if (emptyFilter) emptyFilter.classList.toggle('hidden', visibleCount > 0);
        }

        document.querySelectorAll('.cat-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeCategory = btn.dataset.categoryTab;
                document.querySelectorAll('.cat-tab').forEach(function (other) {
                    const isSelf = other === btn;
                    other.setAttribute('aria-selected', isSelf ? 'true' : 'false');
                    other.className = isSelf
                        ? 'cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#0F5C5E] text-white border border-[#0F5C5E]'
                        : 'cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#FAF8F3] text-[#1A2228] border border-[#CCC6B6] hover:bg-[#EFECE3]';
                });
                applyFilter();
            });
        });

        if (searchInput) searchInput.addEventListener('input', applyFilter);
    })();
</script>
@endpush
