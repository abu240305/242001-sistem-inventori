<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Daftar Permintaan Barang</h1>
            @can('create', App\Models\Permintaan::class)
                <a href="{{ route('permintaans.create') }}" class="nb-btn bg-[#FACC15] text-[#111111]">
                    + Ajukan Permintaan
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter Status --}}
        <form method="GET" action="{{ route('permintaans.index') }}" class="nb-card p-4 flex flex-wrap gap-3 items-end">
            <div class="w-56">
                <x-input-label for="status" value="Filter Status" />
                <select id="status" name="status" class="nb-input mt-1 block w-full">
                    <option value="">Semua Status</option>
                    @foreach (App\Models\Permintaan::STATUSES as $statusOption)
                        <option value="{{ $statusOption }}" @selected(request('status') === $statusOption)>
                            {{ ucfirst($statusOption) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @can('kelola-master')
                <label class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider pb-2.5 cursor-pointer">
                    <input type="checkbox" name="trashed" value="1" @checked($showTrashed) class="border-2 border-[#111111] dark:border-[#E6E2D8] rounded-none text-[#111111] focus:ring-0">
                    <span>Arsip Terhapus</span>
                </label>
            @endcan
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
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Tanggal</th>
                            <th class="py-3 px-4 text-left">Pemohon</th>
                            <th class="py-3 px-4 text-left">Keperluan</th>
                            <th class="py-3 px-4 text-left">Barang</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($permintaans as $permintaan)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-mono text-xs font-bold">{{ $permintaan->kode_permintaan }}</td>
                                <td class="py-3 px-4 font-mono text-xs whitespace-nowrap">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $permintaan->user->name }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8] max-w-xs truncate">{{ $permintaan->keperluan }}</td>
                                <td class="py-3 px-4 font-mono text-xs">{{ $permintaan->barangs->count() }} item</td>
                                <td class="py-3 px-4">
                                    <x-status-badge :status="$permintaan->status" />
                                </td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    @if ($showTrashed)
                                        <form action="{{ route('permintaans.restore', $permintaan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">Pulihkan</button>
                                        </form>
                                    @else
                                        <a href="{{ route('permintaans.show', $permintaan) }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">Detail</a>
                                        @can('delete', $permintaan)
                                            <form action="{{ route('permintaans.destroy', $permintaan) }}" method="POST" class="inline" onsubmit="return confirm('Arsipkan permintaan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">Hapus</button>
                                            </form>
                                        @endcan
                                    @endif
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
    </div>
</x-app-layout>
