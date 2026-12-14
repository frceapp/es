@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Gejala' : 'Tambah Gejala') . ' — ErgoPakar WFH')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                {{ $isEdit ? "Ubah Gejala ({$gejala->kode})" : 'Tambah Gejala / Faktor Risiko Baru' }}
            </h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Tulis gejala dengan bahasa sederhana agar mudah dipahami pekerja WFH saat mengisi diagnosa.
            </p>
        </div>
        <a href="{{ route('gejala.index') }}" class="btn-secondary">Kembali</a>
    </div>

    <form action="{{ $isEdit ? route('gejala.update', $gejala) : route('gejala.store') }}"
          method="POST" data-loading-submit class="clinical-panel p-6 space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="kode" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Kode Gejala <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="kode" name="kode" type="text" required maxlength="20"
                    value="{{ old('kode', $gejala->kode) }}"
                    placeholder="G15"
                    class="clinical-input font-mono uppercase @error('kode') border-[#B91C1C] @enderror">
                @error('kode')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Kategori <span class="text-[#B91C1C]">*</span>
                </label>
                <select id="kategori" name="kategori" required class="clinical-input @error('kategori') border-[#B91C1C] @enderror">
                    <option value="">Pilih kategori...</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ old('kategori', $gejala->kategori) === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="urutan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Urutan Tampil <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="urutan" name="urutan" type="number" required min="1" max="999"
                    value="{{ old('urutan', $gejala->urutan) }}"
                    class="clinical-input font-mono tabular-nums @error('urutan') border-[#B91C1C] @enderror">
                @error('urutan')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-xs font-semibold text-[#1A2228] mb-1">
                Deskripsi Gejala / Faktor Risiko WFH <span class="text-[#B91C1C]">*</span>
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="3" required maxlength="500"
                placeholder="Contoh: Rasa tegang atau nyeri pada area leher dan bahu setelah menatap layar laptop"
                class="clinical-input @error('deskripsi') border-[#B91C1C] @enderror">{{ old('deskripsi', $gejala->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="aktif" value="1"
                    {{ old('aktif', $gejala->aktif) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#CCC6B6] text-[#0F5C5E] focus:ring-[#0F5C5E]">
                <span class="text-sm font-medium text-[#1A2228]">Tampilkan gejala ini pada formulir diagnosa</span>
            </label>
        </div>

        <div class="pt-4 border-t border-[#E4E0D5] flex justify-end gap-2.5">
            <a href="{{ route('gejala.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Gejala Baru' }}
            </button>
        </div>
    </form>
</div>
@endsection
