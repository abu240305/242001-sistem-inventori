<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Barang: {{ $barang->nama }}</h2>
            <a href="{{ route('barangs.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col sm:flex-row gap-6">
                <div class="shrink-0">
                    @if ($barang->foto)
                        <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-40 w-40 object-cover rounded-lg border">
                    @else
                        <div class="h-40 w-40 rounded-lg bg-gray-100 border flex items-center justify-center text-sm text-gray-400">Tidak ada foto</div>
                    @endif
                </div>
                <dl class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Kode Barang</dt>
                        <dd class="font-mono font-semibold text-gray-900">{{ $barang->kode_barang }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Stok Tersedia</dt>
                        <dd class="font-semibold text-gray-900">{{ $barang->stok }} {{ $barang->satuan }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Kategori</dt>
                        <dd class="text-gray-900">{{ $barang->kategori->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Supplier</dt>
                        <dd class="text-gray-900">{{ $barang->supplier->nama }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Deskripsi</dt>
                        <dd class="text-gray-700">{{ $barang->deskripsi ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
