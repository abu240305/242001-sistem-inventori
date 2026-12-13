<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Barang Inventori</h2>
            @can('kelola-master')
                <a href="{{ route('barangs.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                    + Tambah Barang
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            {{-- Filter & Pencarian --}}
            <form method="GET" action="{{ route('barangs.index') }}" class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <x-input-label for="search" value="Cari Nama / Kode" />
                    <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="request('search')" placeholder="Contoh: Laptop atau BRG-001" />
                </div>
                <div class="w-52">
                    <x-input-label for="kategori_id" value="Kategori" />
                    <select id="kategori_id" name="kategori_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('barangs.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold uppercase text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">Foto</th>
                                <th class="py-3 pr-4">Kode</th>
                                <th class="py-3 pr-4">Nama Barang</th>
                                <th class="py-3 pr-4">Kategori</th>
                                <th class="py-3 pr-4">Supplier</th>
                                <th class="py-3 pr-4">Stok</th>
                                <th class="py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($barangs as $barang)
                                <tr>
                                    <td class="py-3 pr-4">
                                        @if ($barang->foto)
                                            <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-10 w-10 object-cover rounded border">
                                        @else
                                            <div class="h-10 w-10 rounded bg-gray-100 border flex items-center justify-center text-xs text-gray-400">N/A</div>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4 font-mono text-xs text-gray-700">{{ $barang->kode_barang }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-900">
                                        <a href="{{ route('barangs.show', $barang) }}" class="hover:underline">{{ $barang->nama }}</a>
                                    </td>
                                    <td class="py-3 pr-4 text-gray-600">{{ $barang->kategori->nama }}</td>
                                    <td class="py-3 pr-4 text-gray-600">{{ $barang->supplier->nama }}</td>
                                    <td class="py-3 pr-4 font-semibold {{ $barang->stok <= 5 ? 'text-red-600' : 'text-gray-800' }}">
                                        {{ $barang->stok }} {{ $barang->satuan }}
                                    </td>
                                    <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('barangs.show', $barang) }}" class="text-gray-600 hover:underline">Detail</a>
                                        @can('kelola-master')
                                            <a href="{{ route('barangs.edit', $barang) }}" class="text-indigo-600 hover:underline">Edit</a>
                                            <form action="{{ route('barangs.destroy', $barang) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">Belum ada data barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $barangs->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
