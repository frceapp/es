@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — ErgoPakar WFH')

@section('content')
<div class="max-w-xl mx-auto my-12 clinical-panel p-8 text-center space-y-4">
    <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#F3EFE6] text-[#0F3D3E] font-mono font-bold text-lg border border-[#E4E0D5]">
        404
    </div>
    <h1 class="text-2xl font-bold text-[#1A2228]">Halaman atau Data Tidak Ditemukan</h1>
    <p class="text-sm text-[#48575B] leading-relaxed">
        Tautan yang Anda buka tidak tersedia atau data konsultasi/basis pengetahuan tersebut telah dihapus.
    </p>
    <div class="pt-2 flex flex-wrap justify-center gap-2.5">
        <a href="{{ route('diagnosa.index') }}" class="btn-primary">Kembali ke Diagnosa Mandiri</a>
        <a href="{{ route('konsultasi.index') }}" class="btn-secondary">Lihat Riwayat Konsultasi</a>
    </div>
</div>
@endsection
