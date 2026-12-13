<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Laporan Rekapitulasi Permintaan</h1>
            <a href="{{ route('laporan.pdf', request()->query()) }}"
               class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                Unduh PDF
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('laporan.index') }}" class="nb-card p-4 flex flex-wrap gap-4 items-end">
            <div>
                <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full font-mono" :value="$filters['tanggal_mulai'] ?? ''" />
                <x-input-error class="mt-1" :messages="$errors->get('tanggal_mulai')" />
            </div>
            <div>
                <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full font-mono" :value="$filters['tanggal_selesai'] ?? ''" />
                <x-input-error class="mt-1" :messages="$errors->get('tanggal_selesai')" />
            </div>
            <div class="w-48">
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="nb-input mt-1 block w-full">
                    <option value="">Semua Status</option>
                    @foreach (App\Models\Permintaan::STATUSES as $statusOption)
                        <option value="{{ $statusOption }}" @selected(($filters['status'] ?? '') === $statusOption)>
                            {{ ucwords(str_replace('_', ' ', $statusOption)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Filter Laporan</x-primary-button>
                <a href="{{ route('laporan.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Reset</a>
            </div>
        </form>

        <div class="nb-card overflow-hidden">
            <div class="px-5 py-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] text-xs font-mono font-bold uppercase">
                Total transaksi ditemukan: {{ $permintaans->count() }}
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Tanggal</th>
                            <th class="py-3 px-4 text-left">Pemohon</th>
                            <th class="py-3 px-4 text-left">Detail Barang</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Approver</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($permintaans as $permintaan)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-mono text-xs font-bold">
                                    <button type="button"
                                            x-data
                                            @click="$dispatch('open-permintaan-detail', @js(route('permintaans.show', $permintaan)))"
                                            class="text-[#2563EB] dark:text-[#FACC15] underline underline-offset-2 font-mono font-bold">
                                        {{ $permintaan->kode_permintaan }}
                                    </button>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs whitespace-nowrap">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $permintaan->user->name }}</td>
                                <td class="py-3 px-4">
                                    <ul class="list-disc list-inside text-xs space-y-0.5">
                                        @foreach ($permintaan->barangs as $barang)
                                            <li>{{ $barang->nama }} ({{ $barang->pivot->jumlah }} {{ $barang->satuan }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3 px-4">
                                    <x-status-badge :status="$permintaan->status" />
                                </td>
                                <td class="py-3 px-4 text-xs font-mono text-[#4B4B45] dark:text-[#A3A8B8]">
                                    {{ $permintaan->approver?->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Tidak ada transaksi sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
