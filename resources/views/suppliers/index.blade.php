<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Master Supplier</h1>
            <button type="button"
                    x-data
                    @click="$dispatch('open-modal', 'tambah-supplier')"
                    class="nb-btn bg-[#FACC15] text-[#111111]">
                + Tambah Supplier
            </button>
        </div>
    </x-slot>

    @php
        $reopenCreate = ($errors->any() && old('_modal') === 'tambah-supplier') || request('modal') === 'tambah-supplier';
        $editTarget = (!$errors->any() && request()->filled('edit')) ? $suppliers->firstWhere('id', (int) request('edit')) : null;
        $reopenEdit = ($errors->any() && old('_modal') === 'edit-supplier') || $editTarget !== null;
    @endphp

    <div x-data="{
            editAction: @js($errors->any() && old('_modal') === 'edit-supplier' ? old('_edit_action') : ($editTarget ? route('suppliers.update', $editTarget) : '')),
            editNama: @js($errors->any() && old('_modal') === 'edit-supplier' ? old('nama', '') : ($editTarget->nama ?? '')),
            editTelepon: @js($errors->any() && old('_modal') === 'edit-supplier' ? old('telepon', '') : ($editTarget->telepon ?? '')),
            editEmail: @js($errors->any() && old('_modal') === 'edit-supplier' ? old('email', '') : ($editTarget->email ?? '')),
            editAlamat: @js($errors->any() && old('_modal') === 'edit-supplier' ? old('alamat', '') : ($editTarget->alamat ?? ''))
        }"
        x-init="
            @if ($reopenCreate)
                $nextTick(() => $dispatch('open-modal', 'tambah-supplier'));
            @elseif ($reopenEdit)
                $nextTick(() => $dispatch('open-modal', 'edit-supplier'));
            @endif
        ">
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
                                    <button type="button"
                                            @click="
                                                editAction = @js(route('suppliers.update', $supplier));
                                                editNama = @js($supplier->nama);
                                                editTelepon = @js($supplier->telepon ?? '');
                                                editEmail = @js($supplier->email ?? '');
                                                editAlamat = @js($supplier->alamat ?? '');
                                                $dispatch('open-modal', 'edit-supplier');
                                            "
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                        Edit
                                    </button>
                                    <button type="button"
                                            @click="$dispatch('open-confirm', {
                                                title: 'Hapus Supplier',
                                                message: @js('Yakin ingin menghapus supplier "' . $supplier->nama . '"?'),
                                                action: @js(route('suppliers.destroy', $supplier)),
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

        {{-- Modal Tambah Supplier --}}
        <x-form-modal name="tambah-supplier" title="Tambah Supplier">
            <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="tambah-supplier">

                <div>
                    <x-input-label for="create_supplier_nama" value="Nama Supplier" />
                    <x-text-input id="create_supplier_nama" name="nama" type="text" class="mt-1 block w-full" :value="$reopenCreate ? old('nama') : ''" required />
                    @if ($reopenCreate)
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="create_supplier_telepon" value="Telepon" />
                        <x-text-input id="create_supplier_telepon" name="telepon" type="text" class="mt-1 block w-full" :value="$reopenCreate ? old('telepon') : ''" />
                    </div>
                    <div>
                        <x-input-label for="create_supplier_email" value="Email" />
                        <x-text-input id="create_supplier_email" name="email" type="email" class="mt-1 block w-full" :value="$reopenCreate ? old('email') : ''" />
                        @if ($reopenCreate)
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        @endif
                    </div>
                </div>

                <div>
                    <x-input-label for="create_supplier_alamat" value="Alamat" />
                    <textarea id="create_supplier_alamat" name="alamat" rows="3" class="nb-input mt-1 block w-full">{{ $reopenCreate ? old('alamat') : '' }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-form-modal>

        {{-- Modal Edit Supplier --}}
        <x-form-modal name="edit-supplier" title="Edit Supplier">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-supplier">
                <input type="hidden" name="_edit_action" :value="editAction">

                <div>
                    <x-input-label for="edit_supplier_nama" value="Nama Supplier" />
                    <x-text-input id="edit_supplier_nama" name="nama" type="text" class="mt-1 block w-full" x-model="editNama" required />
                    @if ($reopenEdit)
                        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="edit_supplier_telepon" value="Telepon" />
                        <x-text-input id="edit_supplier_telepon" name="telepon" type="text" class="mt-1 block w-full" x-model="editTelepon" />
                    </div>
                    <div>
                        <x-input-label for="edit_supplier_email" value="Email" />
                        <x-text-input id="edit_supplier_email" name="email" type="email" class="mt-1 block w-full" x-model="editEmail" />
                        @if ($reopenEdit)
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        @endif
                    </div>
                </div>

                <div>
                    <x-input-label for="edit_supplier_alamat" value="Alamat" />
                    <textarea id="edit_supplier_alamat" name="alamat" rows="3" class="nb-input mt-1 block w-full" x-model="editAlamat"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-primary-button>Perbarui</x-primary-button>
                </div>
            </form>
        </x-form-modal>
    </div>
</x-app-layout>
