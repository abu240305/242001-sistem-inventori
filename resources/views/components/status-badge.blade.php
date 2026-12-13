@props(['status'])

@php
    $styles = [
        'diajukan' => 'bg-[#FEF08A] text-[#111111] border-[#111111] dark:bg-[#FACC15] dark:text-[#111111] dark:border-[#E6E2D8]',
        'diverifikasi' => 'bg-[#BFDBFE] text-[#111111] border-[#111111] dark:bg-[#3B82F6] dark:text-white dark:border-[#E6E2D8]',
        'disetujui' => 'bg-[#C7D2FE] text-[#111111] border-[#111111] dark:bg-[#6366F1] dark:text-white dark:border-[#E6E2D8]',
        'ditolak' => 'bg-[#FECACA] text-[#111111] border-[#111111] dark:bg-[#EF4444] dark:text-white dark:border-[#E6E2D8]',
        'selesai' => 'bg-[#BBF7D0] text-[#111111] border-[#111111] dark:bg-[#22C55E] dark:text-[#111111] dark:border-[#E6E2D8]',
        'pengajuan_pengembalian' => 'bg-[#FED7AA] text-[#111111] border-[#111111] dark:bg-[#F97316] dark:text-[#111111] dark:border-[#E6E2D8]',
        'dikembalikan' => 'bg-[#A5F3FC] text-[#111111] border-[#111111] dark:bg-[#06B6D4] dark:text-[#111111] dark:border-[#E6E2D8]',
    ];
    $class = $styles[$status] ?? 'bg-[#E5E7EB] text-[#111111] border-[#111111]';
    $label = str_replace('_', ' ', $status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 border-2 text-xs font-extrabold uppercase tracking-wider whitespace-nowrap $class"]) }}>
    {{ $label }}
</span>
