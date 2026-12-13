<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Rekapitulasi Permintaan</h2>
            <a href="{{ route('laporan.pdf', request()->query()) }}"
               class="px-4 py-2 bg-red-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-red-500">
                Unduh PDF
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <form method="GET" action="{{ route('laporan.index') }}" class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-4 items-end">
                <div>
                    <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                    <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="$filters['tanggal_mulai'] ?? ''" />
                    <x-input-error class="mt-1" :messages="$errors->get('tanggal_mulai')" />
                </div>
                <div>
                    <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                    <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="$filters['tanggal_selesai'] ?? ''" />
                    <x-input-error class="mt-1" :messages="$errors->get('tanggal_selesai')" />
                </div>
                <div class="w-48">
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Semua Status</option>
                        @foreach (App\Models\Permintaan::STATUSES as $statusOption)
                            <option value="{{ $statusOption }}" @selected(($filters['status'] ?? '') === $statusOption)>
                                {{ ucfirst($statusOption) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <x-primary-button>Filter Laporan</x-primary-button>
                    <a href="{{ route('laporan.index') }}" class="px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold uppercase text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 overflow-x-auto">
                    <div class="mb-3 text-sm text-gray-600">
                        Total transaksi ditemukan: <strong>{{ $permintaans->count() }}</strong>
                    </div>
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-3 pr-4">Kode</th>
                                <th class="py-3 pr-4">Tanggal</th>
                                <th class="py-3 pr-4">Pemohon</th>
                                <th class="py-3 pr-4">Detail Barang</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3">Approver</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($permintaans as $permintaan)
                                <tr>
                                    <td class="py-3 pr-4 font-mono text-xs font-semibold text-gray-900">
                                        <a href="{{ route('permintaans.show', $permintaan) }}" class="text-indigo-600 hover:underline">
                                            {{ $permintaan->kode_permintaan }}
                                        </a>
                                    </td>
                                    <td class="py-3 pr-4 text-gray-600 whitespace-nowrap">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                                    <td class="py-3 pr-4 text-gray-800">{{ $permintaan->user->name }}</td>
                                    <td class="py-3 pr-4 text-gray-700">
                                        <ul class="list-disc list-inside text-xs space-y-0.5">
                                            @foreach ($permintaan->barangs as $barang)
                                                <li>{{ $barang->nama }} ({{ $barang->pivot->jumlah }} {{ $barang->satuan }})</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <x-status-badge :status="$permintaan->status" />
                                    </td>
                                    <td class="py-3 text-gray-600 text-xs">
                                        {{ $permintaan->approver?->name ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-500">Tidak ada transaksi sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
