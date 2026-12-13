<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Katalog Barang Inventori</h1>
            @can('kelola-master')
                <a href="{{ route('barangs.create') }}" class="nb-btn bg-[#FACC15] text-[#111111]">
                    + Tambah Barang
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('barangs.index') }}" class="nb-card p-4 flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <x-input-label for="search" value="Cari Nama / Kode" />
                <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="request('search')" placeholder="Contoh: Laptop atau BRG-001" />
            </div>
            <div class="w-56">
                <x-input-label for="kategori_id" value="Kategori" />
                <select id="kategori_id" name="kategori_id" class="nb-input mt-1 block w-full">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Filter</x-primary-button>
                <a href="{{ route('barangs.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Reset</a>
            </div>
        </form>

        <div class="nb-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left">Foto</th>
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Nama Barang</th>
                            <th class="py-3 px-4 text-left">Kategori</th>
                            <th class="py-3 px-4 text-left">Supplier</th>
                            <th class="py-3 px-4 text-left">Stok</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($barangs as $barang)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4">
                                    @if ($barang->foto)
                                        <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-10 w-10 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
                                    @else
                                        <div class="h-10 w-10 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-center text-[10px] font-mono font-bold text-[#4B4B45] dark:text-[#A3A8B8]">N/A</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-xs font-bold">{{ $barang->kode_barang }}</td>
                                <td class="py-3 px-4 font-bold">
                                    <a href="{{ route('barangs.show', $barang) }}" class="underline underline-offset-2 hover:text-[#2563EB] dark:hover:text-[#FACC15]">{{ $barang->nama }}</a>
                                </td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->kategori->nama }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->supplier->nama }}</td>
                                <td class="py-3 px-4 font-mono font-extrabold {{ $barang->stok <= 5 ? 'text-[#DC2626] dark:text-[#F87171]' : '' }}">
                                    {{ $barang->stok }} {{ $barang->satuan }}
                                </td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('barangs.show', $barang) }}" class="text-xs font-extrabold uppercase underline underline-offset-4">Detail</a>
                                    @can('kelola-master')
                                        <a href="{{ route('barangs.edit', $barang) }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">Edit</a>
                                        <form action="{{ route('barangs.destroy', $barang) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($barangs->hasPages())
                <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                    {{ $barangs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
