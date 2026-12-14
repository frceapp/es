@props(['kategori' => ''])

@php
    $styles = match (true) {
        str_contains($kategori, 'Ergonomi CTS') => 'bg-[#E6F4F4] text-[#0F5C5E] border-[#B6DADA]',
        str_contains($kategori, 'CTS') => 'bg-[#EAF0EF] text-[#0F3D3E] border-[#C4D6D4]',
        str_contains($kategori, 'Ergonomi LBP') => 'bg-[#FEF3C7] text-[#92400E] border-[#FDE68A]',
        str_contains($kategori, 'LBP') => 'bg-[#FFF7ED] text-[#9A3412] border-[#FED7AA]',
        default => 'bg-[#F3EFE6] text-[#3E4B4E] border-[#DDD6C5]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border whitespace-nowrap {$styles}"]) }}>
    {{ $kategori }}
</span>
