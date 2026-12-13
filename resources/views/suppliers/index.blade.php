<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Master Supplier</h1>
            <a href="{{ route('suppliers.create') }}" class="nb-btn bg-[#FACC15] text-[#111111]">
                + Tambah Supplier
            </a>
        </div>
    </x-slot>

    <div class="nb-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm tabular-nums">
                <thead class="nb-table-head">
                    <tr>
                        <th class="py-3 px-4 text-left">Nama Supplier</th>
                        <th class="py-3 px-4 text-left">Telepon</th>
                        <th class="py-3 px-4 text-left">Email</th>
                        <th class="py-3 px-4 text-left">Barang</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                    @forelse ($suppliers as $supplier)
                        <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                            <td class="py-3 px-4 font-bold">
                                {{ $supplier->nama }}
                                @if ($supplier->alamat)
                                    <div class="text-xs font-normal text-[#4B4B45] dark:text-[#A3A8B8]">{{ $supplier->alamat }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">{{ $supplier->telepon ?? '-' }}</td>
                            <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $supplier->email ?? '-' }}</td>
                            <td class="py-3 px-4 font-mono font-bold">{{ $supplier->barangs_count }}</td>
                            <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">Edit</a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Hapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($suppliers->hasPages())
            <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
