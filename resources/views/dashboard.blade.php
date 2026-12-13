<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard {{ ucfirst($user->role) }} — Sistem Manajemen Inventori
            </h2>
            <span class="text-sm text-gray-500">
                Masuk sebagai: <strong>{{ $user->name }}</strong> ({{ strtoupper($user->role) }})
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Ringkasan Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs font-medium text-gray-500 uppercase">Total Jenis Barang</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['total_barang'] }}</div>
                    <div class="mt-1 text-xs text-gray-500">Total stok: {{ $stats['total_stok'] }}</div>
                </div>

                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs font-medium text-gray-500 uppercase">Menunggu Verifikasi</div>
                    <div class="mt-2 text-2xl font-bold text-yellow-600">{{ $stats['permintaan_diajukan'] }}</div>
                    <div class="mt-1 text-xs text-gray-500">Status diajukan</div>
                </div>

                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs font-medium text-gray-500 uppercase">Siap Diserahkan</div>
                    <div class="mt-2 text-2xl font-bold text-indigo-600">{{ $stats['permintaan_disetujui'] }}</div>
                    <div class="mt-1 text-xs text-gray-500">Diverifikasi: {{ $stats['permintaan_diverifikasi'] }}</div>
                </div>

                <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs font-medium text-gray-500 uppercase">Permintaan Selesai</div>
                    <div class="mt-2 text-2xl font-bold text-green-600">{{ $stats['permintaan_selesai'] }}</div>
                    <div class="mt-1 text-xs text-gray-500">Stok menipis (&le; 5): {{ $stats['stok_menipis'] }}</div>
                </div>
            </div>

            {{-- Panduan Tugas per Role --}}
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h3 class="text-base font-semibold text-gray-800 mb-2">Tugas Role {{ ucfirst($user->role) }}</h3>
                @if ($user->hasRole('admin'))
                    <p class="text-sm text-gray-600">
                        Anda mengelola master data (Kategori: {{ $stats['total_kategori'] }}, Supplier: {{ $stats['total_supplier'] }}, Barang: {{ $stats['total_barang'] }}), menyelesaikan penyerahan barang yang sudah disetujui manajer, serta mengunduh laporan rekapitulasi PDF.
                    </p>
                @elseif ($user->hasRole('manajer'))
                    <p class="text-sm text-gray-600">
                        Anda bertugas memverifikasi pengajuan barang dari staff dan memutuskan persetujuan atau penolakan beserta catatan, serta memantau laporan transaksi.
                    </p>
                @else
                    <p class="text-sm text-gray-600">
                        Anda dapat mengajukan permintaan barang beserta berkas pendukung dan memantau status persetujuan pengajuan milik Anda.
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Permintaan Terbaru --}}
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Permintaan Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b text-left text-gray-500">
                                    <th class="py-2 pr-3">Kode</th>
                                    <th class="py-2 pr-3">Pemohon</th>
                                    <th class="py-2 pr-3">Item</th>
                                    <th class="py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($recentPermintaans as $permintaan)
                                    <tr>
                                        <td class="py-2 pr-3 font-medium text-indigo-600">
                                            <a href="{{ route('permintaans.show', $permintaan) }}" class="hover:underline">{{ $permintaan->kode_permintaan }}</a>
                                        </td>
                                        <td class="py-2 pr-3 text-gray-600">{{ $permintaan->user->name }}</td>
                                        <td class="py-2 pr-3 text-gray-600">{{ $permintaan->barangs->count() }} barang</td>
                                        <td class="py-2">
                                            <x-status-badge :status="$permintaan->status" />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data permintaan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Barang Stok Menipis --}}
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800 mb-4">Peringatan Stok Menipis (&le; 5)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b text-left text-gray-500">
                                    <th class="py-2 pr-3">Kode</th>
                                    <th class="py-2 pr-3">Barang</th>
                                    <th class="py-2 pr-3">Kategori</th>
                                    <th class="py-2">Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($stokMenipis as $barang)
                                    <tr>
                                        <td class="py-2 pr-3 font-medium text-gray-900">{{ $barang->kode_barang }}</td>
                                        <td class="py-2 pr-3 text-gray-700">{{ $barang->nama }}</td>
                                        <td class="py-2 pr-3 text-gray-600">{{ $barang->kategori->nama }}</td>
                                        <td class="py-2 font-semibold text-red-600">{{ $barang->stok }} {{ $barang->satuan }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">Semua stok barang aman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
