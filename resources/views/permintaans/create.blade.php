<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajukan Permintaan Barang</h2>
            <a href="{{ route('permintaans.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @php
                    $initialItems = old('items', [['barang_id' => '', 'jumlah' => 1]]);
                @endphp

                <form method="POST" action="{{ route('permintaans.store') }}" enctype="multipart/form-data"
                      x-data="{ items: @js($initialItems) }" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="tanggal_permintaan" value="Tanggal Permintaan" />
                            <x-text-input id="tanggal_permintaan" name="tanggal_permintaan" type="date" class="mt-1 block w-full" :value="old('tanggal_permintaan', now()->toDateString())" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_permintaan')" />
                        </div>
                        <div>
                            <x-input-label for="berkas_pendukung" value="Berkas Pendukung (PDF/JPG/PNG, opsional)" />
                            <input id="berkas_pendukung" name="berkas_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-gray-600" />
                            <x-input-error class="mt-2" :messages="$errors->get('berkas_pendukung')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="keperluan" value="Keperluan / Alasan Permintaan" />
                        <textarea id="keperluan" name="keperluan" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('keperluan') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('keperluan')" />
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-semibold text-gray-800">Daftar Barang Diminta</h3>
                            <button type="button" @click="items.push({ barang_id: '', jumlah: 1 })"
                                    class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded border border-indigo-200 hover:bg-indigo-100">
                                + Tambah Baris Barang
                            </button>
                        </div>

                        <x-input-error class="mb-2" :messages="$errors->get('items')" />

                        <div class="space-y-3">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center bg-gray-50 p-3 rounded border">
                                    <div class="flex-1 w-full">
                                        <select :name="`items[${index}][barang_id]`" x-model="item.barang_id" required
                                                class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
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
                                               class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" placeholder="Jumlah" />
                                    </div>
                                    <button type="button" x-show="items.length > 1" @click="items.splice(index, 1)"
                                            class="text-xs text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </div>
                            </template>
                        </div>

                        @foreach ($errors->get('items.*.*') as $messages)
                            @foreach ($messages as $message)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @endforeach
                        @endforeach
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <x-primary-button>Kirim Pengajuan</x-primary-button>
                        <a href="{{ route('permintaans.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
