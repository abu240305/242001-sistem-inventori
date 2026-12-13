@php
    $reopenEditPermintaan = $errors->any() && old('_modal') === 'edit-permintaan';
    $initialEditItems = $reopenEditPermintaan
        ? old('items', [['barang_id' => '', 'jumlah' => 1]])
        : [['barang_id' => '', 'jumlah' => 1]];
@endphp

<div x-data="{
        editAction: @js($reopenEditPermintaan ? old('_edit_action', '') : ''),
        editTanggal: @js($reopenEditPermintaan ? old('tanggal_permintaan', '') : ''),
        editKeperluan: @js($reopenEditPermintaan ? old('keperluan', '') : ''),
        editItems: @js($initialEditItems)
     }"
     x-init="
        @if ($reopenEditPermintaan)
            $nextTick(() => $dispatch('open-modal', 'edit-permintaan'));
        @endif
     "
     @open-edit-permintaan.window="
        editAction = $event.detail.action;
        editTanggal = $event.detail.tanggal;
        editKeperluan = $event.detail.keperluan;
        editItems = $event.detail.items && $event.detail.items.length ? $event.detail.items : [{ barang_id: '', jumlah: 1 }];
        $dispatch('open-modal', 'edit-permintaan');
     ">
    <x-form-modal name="edit-permintaan" title="Ubah Pengajuan Permintaan" maxWidth="2xl">
        <form method="POST" :action="editAction" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit-permintaan">
            <input type="hidden" name="_edit_action" :value="editAction">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="edit_tanggal_permintaan" value="Tanggal Permintaan" />
                    <x-text-input id="edit_tanggal_permintaan" name="tanggal_permintaan" type="date" class="mt-1 block w-full font-mono" x-model="editTanggal" required />
                    @if ($reopenEditPermintaan)<x-input-error class="mt-1" :messages="$errors->get('tanggal_permintaan')" />@endif
                </div>
                <div>
                    <x-input-label for="edit_berkas_pendukung" value="Ganti Berkas Pendukung (Opsional)" />
                    <input id="edit_berkas_pendukung" name="berkas_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                    @if ($reopenEditPermintaan)<x-input-error class="mt-1" :messages="$errors->get('berkas_pendukung')" />@endif
                </div>
            </div>

            <div>
                <x-input-label for="edit_keperluan" value="Keperluan / Alasan Permintaan" />
                <textarea id="edit_keperluan" name="keperluan" rows="2" class="nb-input mt-1 block w-full" x-model="editKeperluan" required></textarea>
                @if ($reopenEditPermintaan)<x-input-error class="mt-1" :messages="$errors->get('keperluan')" />@endif
            </div>

            <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider">Daftar Barang Diminta</span>
                    <button type="button" @click="editItems.push({ barang_id: '', jumlah: 1 })"
                            class="nb-btn bg-[#DBEAFE] dark:bg-[#1E3A8A] text-[#111111] dark:text-white">
                        + Baris Barang
                    </button>
                </div>

                @if ($reopenEditPermintaan)<x-input-error class="mb-2" :messages="$errors->get('items')" />@endif

                <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                    <template x-for="(item, index) in editItems" :key="index">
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
                            <button type="button" x-show="editItems.length > 1" @click="editItems.splice(index, 1)"
                                    class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                Hapus
                            </button>
                        </div>
                    </template>
                </div>

                @if ($reopenEditPermintaan)
                    @foreach ($errors->get('items.*.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="mt-1 text-xs font-bold text-[#DC2626] dark:text-[#F87171]">{{ $message }}</p>
                        @endforeach
                    @endforeach
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-primary-button>Simpan Perubahan</x-primary-button>
            </div>
        </form>
    </x-form-modal>
</div>
