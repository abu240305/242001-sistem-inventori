<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Detail Barang: {{ $barang->nama }}</h1>
            <a href="{{ route('barangs.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl nb-card p-6 flex flex-col sm:flex-row gap-6">
        <div class="shrink-0">
            @if ($barang->foto)
                <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-44 w-44 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
            @else
                <div class="h-44 w-44 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-center text-xs font-mono font-bold text-[#4B4B45] dark:text-[#A3A8B8]">TIDAK ADA FOTO</div>
            @endif
        </div>
        <dl class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Kode Barang</dt>
                <dd class="mt-1 font-mono font-bold">{{ $barang->kode_barang }}</dd>
            </div>
            <div>
                <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Stok Tersedia</dt>
                <dd class="mt-1 font-mono font-extrabold text-lg {{ $barang->stok <= 5 ? 'text-[#DC2626] dark:text-[#F87171]' : '' }}">
                    {{ $barang->stok }} {{ $barang->satuan }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Kategori</dt>
                <dd class="mt-1 font-semibold">{{ $barang->kategori->nama }}</dd>
            </div>
            <div>
                <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Supplier</dt>
                <dd class="mt-1 font-semibold">{{ $barang->supplier->nama }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Deskripsi</dt>
                <dd class="mt-1 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->deskripsi ?? '-' }}</dd>
            </div>
        </dl>
    </div>
</x-app-layout>
