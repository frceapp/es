@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Gangguan' : 'Tambah Gangguan') . ' — ErgoPakar WFH')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                {{ $isEdit ? "Ubah Gangguan ({$gangguan->kode})" : 'Tambah Gangguan Muskuloskeletal Baru' }}
            </h1>
            <p class="mt-1 text-sm text-[#48575B]">
                Lengkapi kode hipotesis, nama gangguan, penjelasan klinis, serta panduan penanganan awal bagi pekerja.
            </p>
        </div>
        <a href="{{ route('gangguan.index') }}" class="btn-secondary">Kembali</a>
    </div>

    <form action="{{ $isEdit ? route('gangguan.update', $gangguan) : route('gangguan.store') }}"
          method="POST" data-loading-submit class="clinical-panel p-6 space-y-5">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="kode" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Kode Gangguan <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="kode" name="kode" type="text" required maxlength="20"
                    value="{{ old('kode', $gangguan->kode) }}"
                    placeholder="P03"
                    class="clinical-input font-mono uppercase @error('kode') border-[#B91C1C] @enderror">
                <p class="mt-1 text-xs text-[#48575B]">Format ringkas seperti P01, P02, P03.</p>
                @error('kode')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="nama" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Nama Gangguan <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="nama" name="nama" type="text" required maxlength="150"
                    value="{{ old('nama', $gangguan->nama) }}"
                    placeholder="Contoh: Cervical Syndrome (Nyeri Leher)"
                    class="clinical-input @error('nama') border-[#B91C1C] @enderror">
                @error('nama')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="deskripsi_klinis" class="block text-xs font-semibold text-[#1A2228] mb-1">
                Deskripsi Klinis <span class="text-[#B91C1C]">*</span>
            </label>
            <textarea id="deskripsi_klinis" name="deskripsi_klinis" rows="3" required
                placeholder="Jelaskan penyebab dan kondisi medis gangguan ini bagi pekerja WFH..."
                class="clinical-input @error('deskripsi_klinis') border-[#B91C1C] @enderror">{{ old('deskripsi_klinis', $gangguan->deskripsi_klinis) }}</textarea>
            @error('deskripsi_klinis')
                <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="saran_penanganan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                Saran Penanganan Awal <span class="text-[#B91C1C]">*</span>
            </label>
            <textarea id="saran_penanganan" name="saran_penanganan" rows="3" required
                placeholder="Tuliskan langkah ergonomi, peregangan, dan kapan harus berkonsultasi ke dokter..."
                class="clinical-input @error('saran_penanganan') border-[#B91C1C] @enderror">{{ old('saran_penanganan', $gangguan->saran_penanganan) }}</textarea>
            @error('saran_penanganan')
                <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="aktif" value="1"
                    {{ old('aktif', $gangguan->aktif) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#CCC6B6] text-[#0F5C5E] focus:ring-[#0F5C5E]">
                <span class="text-sm font-medium text-[#1A2228]">Aktifkan gangguan ini dalam perhitungan diagnosa</span>
            </label>
        </div>

        <div class="pt-4 border-t border-[#E4E0D5] flex justify-end gap-2.5">
            <a href="{{ route('gangguan.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Gangguan Baru' }}
            </button>
        </div>
    </form>
</div>
@endsection
