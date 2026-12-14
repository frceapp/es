@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Aturan' : 'Tambah Aturan') . ' — ErgoPakar WFH')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                {{ $isEdit ? "Ubah Aturan Pakar ({$aturan->kode})" : 'Tambah Aturan Pakar Baru' }}
            </h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Tentukan relasi Gejala (IF) menuju Gangguan (THEN) serta nilai MB dan MD untuk menghitung CF_pakar secara otomatis.
            </p>
        </div>
        <a href="{{ route('aturan.index') }}" class="btn-secondary">Kembali</a>
    </div>

    <form action="{{ $isEdit ? route('aturan.update', $aturan) : route('aturan.store') }}"
          method="POST" data-loading-submit class="clinical-panel p-6 space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="kode" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Kode Aturan <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="kode" name="kode" type="text" required maxlength="20"
                    value="{{ old('kode', $aturan->kode) }}"
                    placeholder="R17"
                    class="clinical-input font-mono uppercase @error('kode') border-[#B91C1C] @enderror">
                @error('kode')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="urutan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Urutan Iterasi (per Gangguan) <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="urutan" name="urutan" type="number" required min="1" max="999"
                    value="{{ old('urutan', $aturan->urutan) }}"
                    class="clinical-input font-mono tabular-nums @error('urutan') border-[#B91C1C] @enderror">
                @error('urutan')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="gangguan_id" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Gangguan Tujuan (THEN) <span class="text-[#B91C1C]">*</span>
                </label>
                <select id="gangguan_id" name="gangguan_id" required class="clinical-input @error('gangguan_id') border-[#B91C1C] @enderror">
                    <option value="">Pilih gangguan...</option>
                    @foreach ($gangguanOptions as $g)
                        <option value="{{ $g->id }}" {{ (string) old('gangguan_id', $aturan->gangguan_id) === (string) $g->id ? 'selected' : '' }}>
                            {{ $g->kode }} — {{ $g->nama }}
                        </option>
                    @endforeach
                </select>
                @error('gangguan_id')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="gejala_id" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Gejala Pemicu (IF) <span class="text-[#B91C1C]">*</span>
                </label>
                <select id="gejala_id" name="gejala_id" required class="clinical-input @error('gejala_id') border-[#B91C1C] @enderror">
                    <option value="">Pilih gejala...</option>
                    @foreach ($gejalaOptions as $gej)
                        <option value="{{ $gej->id }}" {{ (string) old('gejala_id', $aturan->gejala_id) === (string) $gej->id ? 'selected' : '' }}>
                            {{ $gej->kode }} — {{ \Illuminate\Support\Str::limit($gej->deskripsi, 68) }}
                        </option>
                    @endforeach
                </select>
                @error('gejala_id')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="bobot_mb" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Nilai MB (Belief) <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="bobot_mb" name="bobot_mb" type="number" step="0.01" min="0" max="1" required
                    value="{{ old('bobot_mb', number_format((float) $aturan->bobot_mb, 2, '.', '')) }}"
                    class="clinical-input font-mono tabular-nums @error('bobot_mb') border-[#B91C1C] @enderror">
                @error('bobot_mb')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bobot_md" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Nilai MD (Disbelief) <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="bobot_md" name="bobot_md" type="number" step="0.01" min="0" max="1" required
                    value="{{ old('bobot_md', number_format((float) $aturan->bobot_md, 2, '.', '')) }}"
                    class="clinical-input font-mono tabular-nums @error('bobot_md') border-[#B91C1C] @enderror">
                @error('bobot_md')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-md border border-[#D1DFDD] bg-[#F3EFE6] px-4 py-2.5">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#48575B]">CF_pakar (MB - MD)</div>
                <div id="preview-cf-pakar" class="font-mono tabular-nums text-lg font-bold text-[#0F3D3E]">
                    {{ number_format((float) $aturan->bobot_mb - (float) $aturan->bobot_md, 2) }}
                </div>
            </div>
        </div>

        <div class="rounded-md border border-[#E4E0D5] bg-[#FAF8F3] px-4 py-3 text-xs text-[#1A2228]">
            <span class="font-semibold text-[#0F5C5E]">Pratinjau Aturan:</span>
            <span id="preview-rule-text" class="ml-1 text-[#48575B]">Pilih gejala dan gangguan untuk melihat bunyi aturan.</span>
        </div>

        <div class="pt-1">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="aktif" value="1"
                    {{ old('aktif', $aturan->aktif) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#CCC6B6] text-[#0F5C5E] focus:ring-[#0F5C5E]">
                <span class="text-sm font-medium text-[#1A2228]">Aktifkan aturan ini pada mesin inferensi CF</span>
            </label>
        </div>

        <div class="pt-4 border-t border-[#E4E0D5] flex justify-end gap-2.5">
            <a href="{{ route('aturan.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aturan Baru' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const mbInput = document.getElementById('bobot_mb');
        const mdInput = document.getElementById('bobot_md');
        const cfOut = document.getElementById('preview-cf-pakar');
        const gangSel = document.getElementById('gangguan_id');
        const gejSel = document.getElementById('gejala_id');
        const ruleOut = document.getElementById('preview-rule-text');

        function refreshPreview() {
            const mb = parseFloat(mbInput.value) || 0;
            const md = parseFloat(mdInput.value) || 0;
            cfOut.textContent = (mb - md).toFixed(2);

            const gText = gangSel.options[gangSel.selectedIndex]?.text || '...';
            const jText = gejSel.options[gejSel.selectedIndex]?.text || '...';
            if (gangSel.value && gejSel.value) {
                ruleOut.textContent = 'IF (' + jText + ') THEN (' + gText + ')';
                ruleOut.className = 'font-mono ml-1 text-[#1A2228]';
            } else {
                ruleOut.textContent = 'Pilih gejala dan gangguan untuk melihat bunyi aturan.';
                ruleOut.className = 'ml-1 text-[#48575B]';
            }
        }

        [mbInput, mdInput, gangSel, gejSel].forEach(el => el && el.addEventListener('input', refreshPreview));
        [gangSel, gejSel].forEach(el => el && el.addEventListener('change', refreshPreview));
        refreshPreview();
    })();
</script>
@endpush
