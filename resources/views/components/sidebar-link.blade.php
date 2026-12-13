@props(['active' => false])

@php
    $classes = $active
        ? 'bg-[#FACC15] text-[#111111] border-2 border-[#111111] dark:border-[#E6E2D8] shadow-[3px_3px_0px_0px_#111111] dark:shadow-[3px_3px_0px_0px_#E6E2D8] font-extrabold'
        : 'text-[#111111] dark:text-[#E6E2D8] border-2 border-transparent hover:border-[#111111] dark:hover:border-[#E6E2D8] hover:bg-[#EAE5DA] dark:hover:bg-[#222733] font-semibold';
@endphp

<a {{ $attributes->merge(['class' => "flex items-center gap-3 px-3 py-2.5 text-sm transition-all duration-100 $classes"]) }}>
    {{ $slot }}
</a>
