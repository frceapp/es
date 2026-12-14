@props(['risk' => 'Tidak Terindikasi'])

@php
    $styles = match ($risk) {
        'Risiko Sangat Tinggi' => 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]',
        'Risiko Tinggi' => 'bg-[#FFEDD5] text-[#9A3412] border-[#FDBA74]',
        'Risiko Sedang' => 'bg-[#FEF3C7] text-[#92400E] border-[#FCD34D]',
        'Risiko Rendah' => 'bg-[#ECFDF5] text-[#166534] border-[#A7F3D0]',
        default => 'bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border whitespace-nowrap {$styles}"]) }}>
    {{ $risk }}
</span>
