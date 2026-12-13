@can('create', App\Models\Permintaan::class)
    @php
        $reopenPermintaanModal = ($errors->any() && old('_modal') === 'tambah-permintaan')
            || request('modal') === 'tambah-permintaan';
        $initialItems = old('_modal') === 'tambah-permintaan'
            ? old('items', [['barang_id' => '', 'jumlah' => 1]])
            : [['barang_id' => '', 'jumlah' => 1]];
    @endphp

    <div x-data
         x-init="
            @if ($reopenPermintaanModal)
                $nextTick(() => $dispatch('open-modal', 'tambah-permintaan'));
            @endif
         ">
        <x-form-modal name="tambah-permintaan" title="Ajukan Permintaan Barang" maxWidth="2xl">
            <form method="POST" action="{{ route('permintaans.store') }}" enctype="multipart/form-data"
                  x-data="{ items: @js($initialItems) }" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="tambah-permintaan">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="modal_tanggal_permintaan" value="Tanggal Permintaan" />
                        <x-text-input id="modal_tanggal_permintaan" name="tanggal_permintaan" type="date" class="mt-1 block w-full font-mono" :value="old('_modal') === 'tambah-permintaan' ? old('tanggal_permintaan', now()->toDateString()) : now()->toDateString()" required />
                        @if (old('_modal') === 'tambah-permintaan')<x-input-error class="mt-1" :messages="$errors->get('tanggal_permintaan')" />@endif
                    </div>
                    <div>
                        <x-input-label for="modal_berkas_pendukung" value="Berkas Pendukung (PDF/JPG/PNG)" />
                        <input id="modal_berkas_pendukung" name="berkas_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                        @if (old('_modal') === 'tambah-permintaan')<x-input-error class="mt-1" :messages="$errors->get('berkas_pendukung')" />@endif
                    </div>
                </div>

                <div>
                    <x-input-label for="modal_keperluan" value="Keperluan / Alasan Permintaan" />
                    <textarea id="modal_keperluan" name="keperluan" rows="2" class="nb-input mt-1 block w-full" required>{{ old('_modal') === 'tambah-permintaan' ? old('keperluan') : '' }}</textarea>
                    @if (old('_modal') === 'tambah-permintaan')<x-input-error class="mt-1" :messages="$errors->get('keperluan')" />@endif
                </div>

                <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider">Daftar Barang Diminta</span>
                        <button type="button" @click="items.push({ barang_id: '', jumlah: 1 })"
                                class="nb-btn bg-[#DBEAFE] dark:bg-[#1E3A8A] text-[#111111] dark:text-white">
                            + Baris Barang
                        </button>
                    </div>

                    @if (old('_modal') === 'tambah-permintaan')<x-input-error class="mb-2" :messages="$errors->get('items')" />@endif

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

                    @if (old('_modal') === 'tambah-permintaan')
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
    </div>
@endcan
