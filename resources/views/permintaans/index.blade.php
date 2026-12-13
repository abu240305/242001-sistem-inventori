<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Daftar Permintaan Barang</h1>
            @can('create', App\Models\Permintaan::class)
                <button type="button"
                        x-data
                        @click="$dispatch('open-modal', 'tambah-permintaan')"
                        class="nb-btn bg-[#FACC15] text-[#111111] shrink-0">
                    + Ajukan Permintaan
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter Status --}}
        <form method="GET" action="{{ route('permintaans.index') }}" class="nb-card p-4 flex flex-wrap gap-3 items-end">
            <div class="w-60">
                <x-input-label for="status" value="Filter Status" />
                <select id="status" name="status" class="nb-input mt-1 block w-full">
                    <option value="">Semua Status</option>
                    @foreach (App\Models\Permintaan::STATUSES as $statusOption)
                        <option value="{{ $statusOption }}" @selected(request('status') === $statusOption)>
                            {{ ucwords(str_replace('_', ' ', $statusOption)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Terapkan</x-primary-button>
                <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Reset</a>
            </div>
        </form>

        <div class="nb-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left whitespace-nowrap">Kode</th>
                            <th class="py-3 px-4 text-left whitespace-nowrap">Tanggal</th>
                            <th class="py-3 px-4 text-left whitespace-nowrap">Pemohon</th>
                            <th class="py-3 px-4 text-left">Keperluan</th>
                            <th class="py-3 px-4 text-left whitespace-nowrap">Barang</th>
                            <th class="py-3 px-4 text-left whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($permintaans as $permintaan)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-mono text-xs font-bold whitespace-nowrap">{{ $permintaan->kode_permintaan }}</td>
                                <td class="py-3 px-4 font-mono text-xs whitespace-nowrap">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold whitespace-nowrap">{{ $permintaan->user->name }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8] max-w-[220px] truncate">{{ $permintaan->keperluan }}</td>
                                <td class="py-3 px-4 font-mono text-xs whitespace-nowrap">{{ $permintaan->barangs->count() }} item</td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <x-status-badge :status="$permintaan->status" />
                                </td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    <button type="button"
                                            @click="$dispatch('open-permintaan-detail', @js(route('permintaans.show', $permintaan)))"
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                        Detail
                                    </button>
                                    @can('update', $permintaan)
                                        <button type="button"
                                                @click="$dispatch('open-edit-permintaan', {
                                                    action: @js(route('permintaans.update', $permintaan)),
                                                    tanggal: @js($permintaan->tanggal_permintaan->toDateString()),
                                                    keperluan: @js($permintaan->keperluan),
                                                    items: @js($permintaan->barangs->map(fn ($b) => ['barang_id' => (string) $b->id, 'jumlah' => $b->pivot->jumlah])->values())
                                                })"
                                                class="text-xs font-extrabold uppercase underline underline-offset-4">
                                            Ubah
                                        </button>
                                    @endcan
                                    @can('delete', $permintaan)
                                        <button type="button"
                                                @click="$dispatch('open-confirm', {
                                                    title: 'Pindahkan ke Trash',
                                                    message: @js('Pindahkan pengajuan ' . $permintaan->kode_permintaan . ' ke Trash? Anda masih bisa memulihkannya nanti.'),
                                                    action: @js(route('permintaans.destroy', $permintaan)),
                                                    method: 'DELETE',
                                                    confirmText: 'Pindahkan ke Trash',
                                                    variant: 'danger'
                                                })"
                                                class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                            Hapus
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data permintaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($permintaans->hasPages())
                <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                    {{ $permintaans->links() }}
                </div>
            @endif
        </div>

        @include('permintaans._create-modal')
        @include('permintaans._edit-modal')
    </div>
</x-app-layout>
