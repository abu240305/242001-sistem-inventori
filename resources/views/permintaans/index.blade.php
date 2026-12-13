<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Permintaan Barang</h2>
            @can('create', App\Models\Permintaan::class)
                <a href="{{ route('permintaans.create') }}" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                    + Ajukan Permintaan
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            {{-- Filter Status --}}
            <form method="GET" action="{{ route('permintaans.index') }}" class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-3 items-end">
                <div class="w-56">
                    <x-input-label for="status" value="Filter Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Semua Status</option>
                        @foreach (App\Models\Permintaan::STATUSES as $statusOption)
                            <option value="{{ $statusOption }}" @selected(request('status') === $statusOption)>
                                {{ ucfirst($statusOption) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @can('kelola-master')
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 pb-2">
                        <input type="checkbox" name="trashed" value="1" @checked($showTrashed) class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Tampilkan Arsip Terhapus</span>
                    </label>
                @endcan
                <div class="flex gap-2">
                    <x-primary-button>Terapkan</x-primary-button>
                    <a href="{{ route('permintaans.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold uppercase text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">Kode</th>
                                <th class="py-3 pr-4">Tanggal</th>
                                <th class="py-3 pr-4">Pemohon</th>
                                <th class="py-3 pr-4">Keperluan</th>
                                <th class="py-3 pr-4">Barang</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($permintaans as $permintaan)
                                <tr>
                                    <td class="py-3 pr-4 font-mono text-xs font-semibold text-gray-900">{{ $permintaan->kode_permintaan }}</td>
                                    <td class="py-3 pr-4 text-gray-600 whitespace-nowrap">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                                    <td class="py-3 pr-4 text-gray-700">{{ $permintaan->user->name }}</td>
                                    <td class="py-3 pr-4 text-gray-600 max-w-xs truncate">{{ $permintaan->keperluan }}</td>
                                    <td class="py-3 pr-4 text-gray-600">{{ $permintaan->barangs->count() }} item</td>
                                    <td class="py-3 pr-4">
                                        <x-status-badge :status="$permintaan->status" />
                                    </td>
                                    <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                        @if ($showTrashed)
                                            <form action="{{ route('permintaans.restore', $permintaan->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-indigo-600 hover:underline">Pulihkan</button>
                                            </form>
                                        @else
                                            <a href="{{ route('permintaans.show', $permintaan) }}" class="text-indigo-600 hover:underline">Detail</a>
                                            @can('delete', $permintaan)
                                                <form action="{{ route('permintaans.destroy', $permintaan) }}" method="POST" class="inline" onsubmit="return confirm('Arsipkan permintaan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                                </form>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">Belum ada data permintaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $permintaans->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
