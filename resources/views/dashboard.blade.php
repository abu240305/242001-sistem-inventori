<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">
                Dashboard {{ ucfirst($user->role) }}
            </h1>
            @can('create', App\Models\Permintaan::class)
                <button type="button" x-data @click="$dispatch('open-modal', 'tambah-permintaan')" class="hidden sm:inline-flex nb-btn bg-[#FACC15] text-[#111111]">
                    + Ajukan Permintaan
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Ringkasan Statistik Operasional --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="nb-card p-5 bg-white dark:bg-[#181C24]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Jenis Barang</span>
                    <span class="px-2 py-0.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] text-[10px] font-mono font-bold">KATALOG</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold tabular-nums">{{ $stats['total_barang'] }}</div>
                <div class="mt-1 text-xs font-mono text-[#4B4B45] dark:text-[#A3A8B8]">Total stok: {{ $stats['total_stok'] }} unit</div>
            </div>

            <div class="nb-card p-5 bg-[#FEF08A] dark:bg-[#422006]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#111111] dark:text-[#FEF08A]">Menunggu Verifikasi</span>
                    <span class="px-2 py-0.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-[10px] font-mono font-bold">ANTRIAN</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold tabular-nums text-[#111111] dark:text-[#FEF08A]">{{ $stats['permintaan_diajukan'] }}</div>
                <div class="mt-1 text-xs font-mono text-[#111111]/80 dark:text-[#FDE047]/90">Status: diajukan</div>
            </div>

            <div class="nb-card p-5 bg-[#DBEAFE] dark:bg-[#172554]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#111111] dark:text-[#BFDBFE]">Siap Diserahkan</span>
                    <span class="px-2 py-0.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-[10px] font-mono font-bold">PROSES</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold tabular-nums text-[#111111] dark:text-[#BFDBFE]">{{ $stats['permintaan_disetujui'] }}</div>
                <div class="mt-1 text-xs font-mono text-[#111111]/80 dark:text-[#93C5FD]">Diverifikasi: {{ $stats['permintaan_diverifikasi'] }}</div>
            </div>

            <div class="nb-card p-5 bg-[#DCFCE7] dark:bg-[#14532D]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#111111] dark:text-[#BBF7D0]">Permintaan Selesai</span>
                    <span class="px-2 py-0.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-[10px] font-mono font-bold">SELESAI</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold tabular-nums text-[#111111] dark:text-[#BBF7D0]">{{ $stats['permintaan_selesai'] }}</div>
                <div class="mt-1 text-xs font-mono text-[#111111]/80 dark:text-[#86EFAC]">
                    Pengajuan kembali: {{ $stats['permintaan_pengembalian'] }} &bull; Kembali: {{ $stats['permintaan_dikembalikan'] }}
                </div>
            </div>
        </div>

        {{-- Ringkasan Peran & Aksi Cepat --}}
        <div class="nb-card p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1 max-w-3xl">
                <h2 class="text-sm font-extrabold uppercase tracking-wider">Fokus Operasional — {{ strtoupper($user->role) }}</h2>
                @if ($user->hasRole('admin'))
                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Akses penuh: kelola master data ({{ $stats['total_kategori'] }} kategori, {{ $stats['total_supplier'] }} supplier, {{ $stats['total_barang'] }} barang), verifikasi &amp; setujui permintaan, selesaikan penyerahan &amp; pengembalian barang, kelola Trash, dan unduh laporan PDF.
                    </p>
                @elseif ($user->hasRole('manajer'))
                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Verifikasi pengajuan masuk dari staff, putuskan persetujuan atau penolakan beserta catatan audit, serta pantau laporan transaksi.
                    </p>
                @else
                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Ajukan permintaan barang kebutuhan operasional beserta berkas pendukung dan pantau progres persetujuan pengajuan milik Anda.
                    </p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                @can('create', App\Models\Permintaan::class)
                    <button type="button" x-data @click="$dispatch('open-modal', 'tambah-permintaan')" class="nb-btn bg-[#FACC15] text-[#111111]">+ Buat Permintaan</button>
                @endcan
                @can('lihat-laporan')
                    <a href="{{ route('laporan.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Buka Laporan</a>
                @endcan
            </div>
        </div>

        {{-- Tabel Utama --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Permintaan Terbaru --}}
            <div class="nb-card overflow-hidden">
                <div class="px-5 py-3.5 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-between">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider">Permintaan Terbaru</h2>
                    <a href="{{ route('permintaans.index') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 hover:text-[#2563EB] dark:hover:text-[#FACC15]">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm tabular-nums">
                        <thead class="nb-table-head">
                            <tr>
                                <th class="py-2.5 px-4 text-left">Kode</th>
                                <th class="py-2.5 px-4 text-left">Pemohon</th>
                                <th class="py-2.5 px-4 text-left">Item</th>
                                <th class="py-2.5 px-4 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                            @forelse ($recentPermintaans as $permintaan)
                                <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-mono text-xs font-bold whitespace-nowrap">
                                    <button type="button"
                                            x-data
                                            @click="$dispatch('open-permintaan-detail', @js(route('permintaans.show', $permintaan)))"
                                            class="text-[#2563EB] dark:text-[#FACC15] underline underline-offset-2 font-mono font-bold">
                                        {{ $permintaan->kode_permintaan }}
                                    </button>
                                </td>
                                    <td class="py-3 px-4 font-medium">{{ $permintaan->user->name }}</td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ $permintaan->barangs->count() }} barang</td>
                                    <td class="py-3 px-4">
                                        <x-status-badge :status="$permintaan->status" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data permintaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Peringatan Stok Menipis --}}
            <div class="nb-card overflow-hidden">
                <div class="px-5 py-3.5 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-between">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider">Peringatan Stok Menipis (&le; 5)</h2>
                    <a href="{{ route('barangs.index') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 hover:text-[#2563EB] dark:hover:text-[#FACC15]">Katalog</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm tabular-nums">
                        <thead class="nb-table-head">
                            <tr>
                                <th class="py-2.5 px-4 text-left">Kode</th>
                                <th class="py-2.5 px-4 text-left">Barang</th>
                                <th class="py-2.5 px-4 text-left">Kategori</th>
                                <th class="py-2.5 px-4 text-left">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                            @forelse ($stokMenipis as $barang)
                                <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                    <td class="py-3 px-4 font-mono text-xs font-bold">{{ $barang->kode_barang }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $barang->nama }}</td>
                                    <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->kategori->nama }}</td>
                                    <td class="py-3 px-4 font-mono font-extrabold text-[#DC2626] dark:text-[#F87171]">
                                        {{ $barang->stok }} {{ $barang->satuan }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Semua stok barang dalam kondisi aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('permintaans._create-modal')
</x-app-layout>
