<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Daftar Permintaan Barang</h1>
            @can('create', App\Models\Permintaan::class)
                <button type="button"
                        x-data
                        @click="$dispatch('open-modal', 'tambah-permintaan')"
                        class="nb-btn bg-[#FACC15] text-[#111111]">
                    + Ajukan Permintaan
                </button>
            @endcan
        </div>
    </x-slot>

    @php
        $reopenCreate = $errors->any() && old('_modal') === 'tambah-permintaan';
        $initialItems = $reopenCreate ? old('items', [['barang_id' => '', 'jumlah' => 1]]) : [['barang_id' => '', 'jumlah' => 1]];
    @endphp

    <div class="space-y-6"
         x-data
         x-init="
            @if ($reopenCreate)
                $nextTick(() => $dispatch('open-modal', 'tambah-permintaan'));
            @endif
         ">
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
                                    <a href="{{ route('permintaans.show', $permintaan) }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">Detail</a>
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

        @can('create', App\Models\Permintaan::class)
            <x-form-modal name="tambah-permintaan" title="Ajukan Permintaan Barang" maxWidth="2xl">
                <form method="POST" action="{{ route('permintaans.store') }}" enctype="multipart/form-data"
                      x-data="{ items: @js($initialItems) }" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="tambah-permintaan">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="modal_tanggal_permintaan" value="Tanggal Permintaan" />
                            <x-text-input id="modal_tanggal_permintaan" name="tanggal_permintaan" type="date" class="mt-1 block w-full font-mono" :value="$reopenCreate ? old('tanggal_permintaan', now()->toDateString()) : now()->toDateString()" required />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('tanggal_permintaan')" />@endif
                        </div>
                        <div>
                            <x-input-label for="modal_berkas_pendukung" value="Berkas Pendukung (PDF/JPG/PNG)" />
                            <input id="modal_berkas_pendukung" name="berkas_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('berkas_pendukung')" />@endif
                        </div>
                    </div>

                    <div>
                        <x-input-label for="modal_keperluan" value="Keperluan / Alasan Permintaan" />
                        <textarea id="modal_keperluan" name="keperluan" rows="2" class="nb-input mt-1 block w-full" required>{{ $reopenCreate ? old('keperluan') : '' }}</textarea>
                        @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('keperluan')" />@endif
                    </div>

                    <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-3">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider">Daftar Barang Diminta</span>
                            <button type="button" @click="items.push({ barang_id: '', jumlah: 1 })"
                                    class="nb-btn bg-[#DBEAFE] dark:bg-[#1E3A8A] text-[#111111] dark:text-white">
                                + Baris Barang
                            </button>
                        </div>

                        @if ($reopenCreate)<x-input-error class="mb-2" :messages="$errors->get('items')" />@endif

                        <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center bg-[#EAE5DA] dark:bg-[#222733] p-2.5 border-2 border-[#111111] dark:border-[#E6E2D8]">
                                    <div class="flex-1 w-full">
                                        <select :name="`items[${index}][barang_id]`" x-model="item.barang_id" required class="nb-input block w-full text-sm">
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach ($barangs as $barang)
                                                <option value="{{ $barang->id }}">
                                                    [{{ $barang->kode_barang }}] {{ $barang->nama }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-28">
                                        <input type="number" min="1" :name="`items[${index}][jumlah]`" x-model="item.jumlah" required class="nb-input block w-full text-sm font-mono" placeholder="Jumlah" />
                                    </div>
                                    <button type="button" x-show="items.length > 1" @click="items.splice(index, 1)"
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                        Hapus
                                    </button>
                                </div>
                            </template>
                        </div>

                        @if ($reopenCreate)
                            @foreach ($errors->get('items.*.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="mt-1 text-xs font-bold text-[#DC2626] dark:text-[#F87171]">{{ $message }}</p>
                                @endforeach
                            @endforeach
                        @endif
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-primary-button>Kirim Pengajuan</x-primary-button>
                    </div>
                </form>
            </x-form-modal>
        @endcan
    </div>
</x-app-layout>
