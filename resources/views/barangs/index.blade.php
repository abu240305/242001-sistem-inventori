<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Katalog Barang Inventori</h1>
            @can('kelola-master')
                <button type="button"
                        x-data
                        @click="$dispatch('open-modal', 'tambah-barang')"
                        class="nb-btn bg-[#FACC15] text-[#111111]">
                    + Tambah Barang
                </button>
            @endcan
        </div>
    </x-slot>

    @php
        $reopenCreate = ($errors->any() && old('_modal') === 'tambah-barang') || request('modal') === 'tambah-barang';
        $editTarget = (!$errors->any() && request()->filled('edit')) ? $barangs->firstWhere('id', (int) request('edit')) : null;
        $reopenEdit = ($errors->any() && old('_modal') === 'edit-barang') || $editTarget !== null;
        $isEditError = $errors->any() && old('_modal') === 'edit-barang';
    @endphp

    <div class="space-y-6"
         x-data="{
            editAction: @js($isEditError ? old('_edit_action') : ($editTarget ? route('barangs.update', $editTarget) : '')),
            editKode: @js($isEditError ? old('kode_barang', '') : ($editTarget->kode_barang ?? '')),
            editNama: @js($isEditError ? old('nama', '') : ($editTarget->nama ?? '')),
            editKategori: @js($isEditError ? old('kategori_id', '') : ($editTarget ? (string) $editTarget->kategori_id : '')),
            editSupplier: @js($isEditError ? old('supplier_id', '') : ($editTarget ? (string) $editTarget->supplier_id : '')),
            editStok: @js($isEditError ? old('stok', 0) : ($editTarget->stok ?? 0)),
            editSatuan: @js($isEditError ? old('satuan', 'pcs') : ($editTarget->satuan ?? 'pcs')),
            editDeskripsi: @js($isEditError ? old('deskripsi', '') : ($editTarget->deskripsi ?? '')),
            editFotoUrl: @js($editTarget && $editTarget->foto ? Storage::url($editTarget->foto) : ''),
            detailKode: '',
            detailNama: '',
            detailKategori: '',
            detailSupplier: '',
            detailStok: '',
            detailDeskripsi: '',
            detailFotoUrl: ''
         }"
         x-init="
            @if ($reopenCreate)
                $nextTick(() => $dispatch('open-modal', 'tambah-barang'));
            @elseif ($reopenEdit)
                $nextTick(() => $dispatch('open-modal', 'edit-barang'));
            @endif
         ">
        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('barangs.index') }}" class="nb-card p-4 flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[200px]">
                <x-input-label for="search" value="Cari Nama / Kode" />
                <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="request('search')" placeholder="Contoh: Laptop atau BRG-001" />
            </div>
            <div class="w-56">
                <x-input-label for="kategori_id" value="Kategori" />
                <select id="kategori_id" name="kategori_id" class="nb-input mt-1 block w-full">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Filter</x-primary-button>
                <a href="{{ route('barangs.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Reset</a>
            </div>
        </form>

        <div class="nb-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-3 px-4 text-left">Foto</th>
                            <th class="py-3 px-4 text-left">Kode</th>
                            <th class="py-3 px-4 text-left">Nama Barang</th>
                            <th class="py-3 px-4 text-left">Kategori</th>
                            <th class="py-3 px-4 text-left">Supplier</th>
                            <th class="py-3 px-4 text-left">Stok</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @forelse ($barangs as $barang)
                            <tr class="hover:bg-[#F4F1EA] dark:hover:bg-[#222733]/60">
                                <td class="py-3 px-4">
                                    @if ($barang->foto)
                                        <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-10 w-10 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
                                    @else
                                        <div class="h-10 w-10 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-center text-[10px] font-mono font-bold text-[#4B4B45] dark:text-[#A3A8B8]">N/A</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-xs font-bold">{{ $barang->kode_barang }}</td>
                                <td class="py-3 px-4 font-bold">
                                    <button type="button"
                                            @click="
                                                detailKode = @js($barang->kode_barang);
                                                detailNama = @js($barang->nama);
                                                detailKategori = @js($barang->kategori->nama);
                                                detailSupplier = @js($barang->supplier->nama);
                                                detailStok = @js($barang->stok . ' ' . $barang->satuan);
                                                detailDeskripsi = @js($barang->deskripsi ?? '-');
                                                detailFotoUrl = @js($barang->foto ? Storage::url($barang->foto) : '');
                                                $dispatch('open-modal', 'detail-barang');
                                            "
                                            class="text-left underline underline-offset-2 hover:text-[#2563EB] dark:hover:text-[#FACC15]">
                                        {{ $barang->nama }}
                                    </button>
                                </td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->kategori->nama }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->supplier->nama }}</td>
                                <td class="py-3 px-4 font-mono font-extrabold {{ $barang->stok <= 5 ? 'text-[#DC2626] dark:text-[#F87171]' : '' }}">
                                    {{ $barang->stok }} {{ $barang->satuan }}
                                </td>
                                <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                    <button type="button"
                                            @click="
                                                detailKode = @js($barang->kode_barang);
                                                detailNama = @js($barang->nama);
                                                detailKategori = @js($barang->kategori->nama);
                                                detailSupplier = @js($barang->supplier->nama);
                                                detailStok = @js($barang->stok . ' ' . $barang->satuan);
                                                detailDeskripsi = @js($barang->deskripsi ?? '-');
                                                detailFotoUrl = @js($barang->foto ? Storage::url($barang->foto) : '');
                                                $dispatch('open-modal', 'detail-barang');
                                            "
                                            class="text-xs font-extrabold uppercase underline underline-offset-4">
                                        Detail
                                    </button>
                                    @can('kelola-master')
                                        <button type="button"
                                                @click="
                                                    editAction = @js(route('barangs.update', $barang));
                                                    editKode = @js($barang->kode_barang);
                                                    editNama = @js($barang->nama);
                                                    editKategori = @js((string) $barang->kategori_id);
                                                    editSupplier = @js((string) $barang->supplier_id);
                                                    editStok = @js($barang->stok);
                                                    editSatuan = @js($barang->satuan);
                                                    editDeskripsi = @js($barang->deskripsi ?? '');
                                                    editFotoUrl = @js($barang->foto ? Storage::url($barang->foto) : '');
                                                    $dispatch('open-modal', 'edit-barang');
                                                "
                                                class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                            Edit
                                        </button>
                                        <button type="button"
                                                @click="$dispatch('open-confirm', {
                                                    title: 'Hapus Barang',
                                                    message: @js('Yakin ingin menghapus barang "' . $barang->nama . '"?'),
                                                    action: @js(route('barangs.destroy', $barang)),
                                                    method: 'DELETE',
                                                    confirmText: 'Ya, Hapus',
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
                                <td colspan="7" class="py-8 text-center text-[#4B4B45] dark:text-[#A3A8B8]">Belum ada data barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($barangs->hasPages())
                <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                    {{ $barangs->links() }}
                </div>
            @endif
        </div>

        @can('kelola-master')
            {{-- Modal Tambah Barang --}}
            <x-form-modal name="tambah-barang" title="Tambah Barang" maxWidth="2xl">
                <form method="POST" action="{{ route('barangs.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="tambah-barang">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="create_kode_barang" value="Kode Barang" />
                            <x-text-input id="create_kode_barang" name="kode_barang" type="text" class="mt-1 block w-full font-mono" :value="$reopenCreate ? old('kode_barang') : ''" required />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('kode_barang')" />@endif
                        </div>
                        <div>
                            <x-input-label for="create_nama_barang" value="Nama Barang" />
                            <x-text-input id="create_nama_barang" name="nama" type="text" class="mt-1 block w-full" :value="$reopenCreate ? old('nama') : ''" required />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('nama')" />@endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="create_kategori_id" value="Kategori" />
                            <select id="create_kategori_id" name="kategori_id" class="nb-input mt-1 block w-full" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected($reopenCreate && old('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('kategori_id')" />@endif
                        </div>
                        <div>
                            <x-input-label for="create_supplier_id" value="Supplier" />
                            <select id="create_supplier_id" name="supplier_id" class="nb-input mt-1 block w-full" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected($reopenCreate && old('supplier_id') == $supplier->id)>{{ $supplier->nama }}</option>
                                @endforeach
                            </select>
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('supplier_id')" />@endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="create_stok" value="Stok Awal" />
                            <x-text-input id="create_stok" name="stok" type="number" min="0" class="mt-1 block w-full font-mono" :value="$reopenCreate ? old('stok', 0) : 0" required />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('stok')" />@endif
                        </div>
                        <div>
                            <x-input-label for="create_satuan" value="Satuan" />
                            <x-text-input id="create_satuan" name="satuan" type="text" class="mt-1 block w-full" :value="$reopenCreate ? old('satuan', 'pcs') : 'pcs'" required />
                            @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('satuan')" />@endif
                        </div>
                    </div>

                    <div>
                        <x-input-label for="create_foto" value="Foto Barang (JPG/PNG/WEBP, maks 2MB)" />
                        <input id="create_foto" name="foto" type="file" accept="image/*" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                        @if ($reopenCreate)<x-input-error class="mt-1" :messages="$errors->get('foto')" />@endif
                    </div>

                    <div>
                        <x-input-label for="create_deskripsi_barang" value="Deskripsi" />
                        <textarea id="create_deskripsi_barang" name="deskripsi" rows="2" class="nb-input mt-1 block w-full">{{ $reopenCreate ? old('deskripsi') : '' }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-primary-button>Simpan Barang</x-primary-button>
                    </div>
                </form>
            </x-form-modal>

            {{-- Modal Edit Barang --}}
            <x-form-modal name="edit-barang" title="Edit Barang" maxWidth="2xl">
                <form method="POST" :action="editAction" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit-barang">
                    <input type="hidden" name="_edit_action" :value="editAction">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="edit_kode_barang" value="Kode Barang" />
                            <x-text-input id="edit_kode_barang" name="kode_barang" type="text" class="mt-1 block w-full font-mono" x-model="editKode" required />
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('kode_barang')" />@endif
                        </div>
                        <div>
                            <x-input-label for="edit_nama_barang" value="Nama Barang" />
                            <x-text-input id="edit_nama_barang" name="nama" type="text" class="mt-1 block w-full" x-model="editNama" required />
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('nama')" />@endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="edit_kategori_id" value="Kategori" />
                            <select id="edit_kategori_id" name="kategori_id" x-model="editKategori" class="nb-input mt-1 block w-full" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('kategori_id')" />@endif
                        </div>
                        <div>
                            <x-input-label for="edit_supplier_id" value="Supplier" />
                            <select id="edit_supplier_id" name="supplier_id" x-model="editSupplier" class="nb-input mt-1 block w-full" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                                @endforeach
                            </select>
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('supplier_id')" />@endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="edit_stok" value="Stok" />
                            <x-text-input id="edit_stok" name="stok" type="number" min="0" class="mt-1 block w-full font-mono" x-model="editStok" required />
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('stok')" />@endif
                        </div>
                        <div>
                            <x-input-label for="edit_satuan" value="Satuan" />
                            <x-text-input id="edit_satuan" name="satuan" type="text" class="mt-1 block w-full" x-model="editSatuan" required />
                            @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('satuan')" />@endif
                        </div>
                    </div>

                    <div>
                        <x-input-label for="edit_foto" value="Ganti Foto Barang (opsional)" />
                        <input id="edit_foto" name="foto" type="file" accept="image/*" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                        @if ($reopenEdit)<x-input-error class="mt-1" :messages="$errors->get('foto')" />@endif
                        <template x-if="editFotoUrl">
                            <div class="mt-2">
                                <img :src="editFotoUrl" alt="Foto saat ini" class="h-16 w-16 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
                            </div>
                        </template>
                    </div>

                    <div>
                        <x-input-label for="edit_deskripsi_barang" value="Deskripsi" />
                        <textarea id="edit_deskripsi_barang" name="deskripsi" rows="2" class="nb-input mt-1 block w-full" x-model="editDeskripsi"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-primary-button>Perbarui Barang</x-primary-button>
                    </div>
                </form>
            </x-form-modal>
        @endcan

        {{-- Modal Detail Barang (Untuk Semua Role) --}}
        <x-form-modal name="detail-barang" title="Detail Barang" maxWidth="2xl">
            <div class="flex flex-col sm:flex-row gap-6">
                <div class="shrink-0">
                    <template x-if="detailFotoUrl">
                        <img :src="detailFotoUrl" :alt="detailNama" class="h-40 w-40 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
                    </template>
                    <template x-if="!detailFotoUrl">
                        <div class="h-40 w-40 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-center text-xs font-mono font-bold text-[#4B4B45] dark:text-[#A3A8B8]">TIDAK ADA FOTO</div>
                    </template>
                </div>
                <dl class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Kode Barang</dt>
                        <dd class="mt-1 font-mono font-bold" x-text="detailKode"></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Stok Tersedia</dt>
                        <dd class="mt-1 font-mono font-extrabold text-lg" x-text="detailStok"></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Nama Barang</dt>
                        <dd class="mt-1 font-bold" x-text="detailNama"></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Kategori</dt>
                        <dd class="mt-1 font-semibold" x-text="detailKategori"></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Supplier</dt>
                        <dd class="mt-1 font-semibold" x-text="detailSupplier"></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Deskripsi</dt>
                        <dd class="mt-1 text-[#4B4B45] dark:text-[#A3A8B8]" x-text="detailDeskripsi"></dd>
                    </div>
                </dl>
            </div>
        </x-form-modal>
    </div>
</x-app-layout>
