<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Master Kategori</h1>
            <button type="button"
                    x-data
                    @click="$dispatch('open-modal', 'tambah-kategori')"
                    class="nb-btn bg-[#FACC15] text-[#111111]">
                + Tambah Kategori
            </button>
        </div>
    </x-slot>

    @php
        $reopenCreate = ($errors->any() && old('_modal') === 'tambah-kategori') || request('modal') === 'tambah-kategori';
        $editTarget = (!$errors->any() && request()->filled('edit')) ? $kategoris->firstWhere('id', (int) request('edit')) : null;
        $reopenEdit = ($errors->any() && old('_modal') === 'edit-kategori') || $editTarget !== null;
    @endphp

    <div x-data="{
            editAction: @js($errors->any() && old('_modal') === 'edit-kategori' ? old('_edit_action') : ($editTarget ? route('kategoris.update', $editTarget) : '')),
            editNama: @js($errors->any() && old('_modal') === 'edit-kategori' ? old('nama', '') : ($editTarget->nama ?? '')),
            editDeskripsi: @js($errors->any() && old('_modal') === 'edit-kategori' ? old('deskripsi', '') : ($editTarget->deskripsi ?? ''))
        }"
        x-init="
            @if ($reopenCreate)
                $nextTick(() => $dispatch('open-modal', 'tambah-kategori'));
            @elseif ($reopenEdit)
                $nextTick(() => $dispatch('open-modal', 'edit-kategori'));
            @endif
        ">
        <div class="nb-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left">Nama Kategori</th>
                            <th class="py-3 px-4 text-left">Deskripsi</th>
                            <th class="py-3 px-4 text-left">Jumlah Barang</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($kategoris as $kategori)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4 font-bold">{{ $kategori->nama }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $kategori->deskripsi ?? '-' }}</td>
                                <td class="py-3 px-4 font-mono font-bold">{{ $kategori->barangs_count }}</td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    <button type="button"
                                            @click="
                                                editAction = @js(route('kategoris.update', $kategori));
                                                editNama = @js($kategori->nama);
                                                editDeskripsi = @js($kategori->deskripsi ?? '');
                                                $dispatch('open-modal', 'edit-kategori');
                                            "
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                        Edit
                                    </button>
                                    <button type="button"
                                            @click="$dispatch('open-confirm', {
                                                title: 'Hapus Kategori',
                                                message: @js('Yakin ingin menghapus kategori "' . $kategori->nama . '"?'),
                                                action: @js(route('kategoris.destroy', $kategori)),
                                                method: 'DELETE',
                                                confirmText: 'Ya, Hapus',
                                                variant: 'danger'
                                            })"
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kategoris->hasPages())
                <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                    {{ $kategoris->links() }}
                </div>
            @endif
        </div>

        {{-- Modal Tambah Kategori --}}
        <x-form-modal name="tambah-kategori" title="Tambah Kategori">
            <form method="POST" action="{{ route('kategoris.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="tambah-kategori">

                <div>
                    <x-input-label for="create_nama" value="Nama Kategori" />
                    <x-text-input id="create_nama" name="nama" type="text" class="mt-1 block w-full" :value="$reopenCreate ? old('nama') : ''" required />
                    @if ($reopenCreate)
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_deskripsi" value="Deskripsi" />
                    <textarea id="create_deskripsi" name="deskripsi" rows="3" class="nb-input mt-1 block w-full">{{ $reopenCreate ? old('deskripsi') : '' }}</textarea>
                    @if ($reopenCreate)
                        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                    @endif
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-form-modal>

        {{-- Modal Edit Kategori --}}
        <x-form-modal name="edit-kategori" title="Edit Kategori">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-kategori">
                <input type="hidden" name="_edit_action" :value="editAction">

                <div>
                    <x-input-label for="edit_nama" value="Nama Kategori" />
                    <x-text-input id="edit_nama" name="nama" type="text" class="mt-1 block w-full" x-model="editNama" required />
                    @if ($reopenEdit)
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit_deskripsi" value="Deskripsi" />
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="nb-input mt-1 block w-full" x-model="editDeskripsi"></textarea>
                    @if ($reopenEdit)
                        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                    @endif
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-primary-button>Perbarui</x-primary-button>
                </div>
            </form>
        </x-form-modal>
    </div>
</x-app-layout>
