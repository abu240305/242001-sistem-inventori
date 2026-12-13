<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">Ajukan Permintaan Barang</h1>
            <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl nb-card p-6">
        @php
            $initialItems = old('items', [['barang_id' => '', 'jumlah' => 1]]);
        @endphp

        <form method="POST" action="{{ route('permintaans.store') }}" enctype="multipart/form-data"
              x-data="{ items: @js($initialItems) }" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="tanggal_permintaan" value="Tanggal Permintaan" />
                    <x-text-input id="tanggal_permintaan" name="tanggal_permintaan" type="date" class="mt-1 block w-full font-mono" :value="old('tanggal_permintaan', now()->toDateString())" required />
                    <x-input-error class="mt-2" :messages="$errors->get('tanggal_permintaan')" />
                </div>
                <div>
                    <x-input-label for="berkas_pendukung" value="Berkas Pendukung (PDF/JPG/PNG, opsional)" />
                    <input id="berkas_pendukung" name="berkas_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
                    <x-input-error class="mt-2" :messages="$errors->get('berkas_pendukung')" />
                </div>
            </div>

            <div>
                <x-input-label for="keperluan" value="Keperluan / Alasan Permintaan" />
                <textarea id="keperluan" name="keperluan" rows="3" class="nb-input mt-1 block w-full" required>{{ old('keperluan') }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('keperluan')" />
            </div>

            <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-4">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider">Daftar Barang Diminta</h2>
                    <button type="button" @click="items.push({ barang_id: '', jumlah: 1 })"
                            class="nb-btn bg-[#DBEAFE] dark:bg-[#1E3A8A] text-[#111111] dark:text-white">
                        + Tambah Baris
                    </button>
                </div>

                <x-input-error class="mb-2" :messages="$errors->get('items')" />

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center bg-[#EAE5DA] dark:bg-[#222733] p-3 border-2 border-[#111111] dark:border-[#E6E2D8]">
                            <div class="flex-1 w-full">
                                <select :name="`items[${index}][barang_id]`" x-model="item.barang_id" required
                                        class="nb-input block w-full text-sm">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}">
                                            [{{ $barang->kode_barang }}] {{ $barang->nama }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-32">
                                <input type="number" min="1" :name="`items[${index}][jumlah]`" x-model="item.jumlah" required
                                       class="nb-input block w-full text-sm font-mono" placeholder="Jumlah" />
                            </div>
                            <button type="button" x-show="items.length > 1" @click="items.splice(index, 1)"
                                    class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#DC2626] dark:text-[#F87171]">
                                Hapus
                            </button>
                        </div>
                    </template>
                </div>

                @foreach ($errors->get('items.*.*') as $messages)
                    @foreach ($messages as $message)
                        <p class="mt-1 text-xs font-bold text-[#DC2626] dark:text-[#F87171]">{{ $message }}</p>
                    @endforeach
                @endforeach
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Kirim Pengajuan</x-primary-button>
                <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
