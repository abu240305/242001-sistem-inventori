<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Kategori</h2>
            <a href="{{ route('kategoris.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                + Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">Nama Kategori</th>
                                <th class="py-3 pr-4">Deskripsi</th>
                                <th class="py-3 pr-4">Jumlah Barang</th>
                                <th class="py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($kategoris as $kategori)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-gray-900">{{ $kategori->nama }}</td>
                                    <td class="py-3 pr-4 text-gray-600">{{ $kategori->deskripsi ?? '-' }}</td>
                                    <td class="py-3 pr-4 text-gray-600">{{ $kategori->barangs_count }}</td>
                                    <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('kategoris.edit', $kategori) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form action="{{ route('kategoris.destroy', $kategori) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $kategoris->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
