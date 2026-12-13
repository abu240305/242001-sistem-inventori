@props(['status'])

@php
    $styles = [
        'diajukan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'diverifikasi' => 'bg-blue-100 text-blue-800 border-blue-200',
        'disetujui' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'ditolak' => 'bg-red-100 text-red-800 border-red-200',
        'selesai' => 'bg-green-100 text-green-800 border-green-200',
    ];
    $class = $styles[$status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border $class"]) }}>
    {{ ucfirst($status) }}
</span>
