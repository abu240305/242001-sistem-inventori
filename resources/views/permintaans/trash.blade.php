<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Trash — Arsip Permintaan</h1>
            <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">&larr; Daftar Permintaan</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="nb-card-sm p-4 bg-[#FEF08A] dark:bg-[#422006] text-xs font-bold text-[#111111] dark:text-[#FEF08A]">
            Data di halaman ini berasal dari penghapusan sementara (Soft Delete). Anda dapat mengembalikan data (Restore / Revert) atau menghapusnya secara permanen dari database.
        </div>

        <div class="nb-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Pemohon</th>
                            <th class="py-3 px-4 text-left">Keperluan</th>
                            <th class="py-3 px-4 text-left">Barang</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Dihapus Pada</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($permintaans as $permintaan)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-mono text-xs font-bold">{{ $permintaan->kode_permintaan }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $permintaan->user->name }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8] max-w-xs truncate">{{ $permintaan->keperluan }}</td>
                                <td class="py-3 px-4 font-mono text-xs">{{ $permintaan->barangs->count() }} item</td>
                                <td class="py-3 px-4">
                                    <x-status-badge :status="$permintaan->status" />
                                </td>
                                <td class="py-3 px-4 font-mono text-xs whitespace-nowrap">{{ $permintaan->deleted_at?->format('d M Y H:i') }}</td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    @can('restore', $permintaan)
                                        <form action="{{ route('permintaans.restore', $permintaan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                                Pulihkan (Revert)
                                            </button>
                                        </form>
                                    @endcan

                                    @can('forceDelete', $permintaan)
                                        <form action="{{ route('permintaans.force-delete', $permintaan->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus PERMANEN permintaan ini? Data tidak bisa dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                                Hapus Permanen
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Trash kosong. Tidak ada permintaan yang dihapus sementara.</td>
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
