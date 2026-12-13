<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="kode_barang" value="Kode Barang" />
            <x-text-input id="kode_barang" name="kode_barang" type="text" class="mt-1 block w-full" :value="old('kode_barang', $barang->kode_barang ?? '')" required />
            <x-input-error class="mt-2" :messages="$errors->get('kode_barang')" />
        </div>
        <div>
            <x-input-label for="nama" value="Nama Barang" />
            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $barang->nama ?? '')" required />
            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="kategori_id" value="Kategori" />
            <select id="kategori_id" name="kategori_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(old('kategori_id', $barang->kategori_id ?? '') == $kategori->id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('kategori_id')" />
        </div>
        <div>
            <x-input-label for="supplier_id" value="Supplier" />
            <select id="supplier_id" name="supplier_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="">-- Pilih Supplier --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $barang->supplier_id ?? '') == $supplier->id)>{{ $supplier->nama }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('supplier_id')" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="stok" value="Stok Awal / Saat Ini" />
            <x-text-input id="stok" name="stok" type="number" min="0" class="mt-1 block w-full" :value="old('stok', $barang->stok ?? 0)" required />
            <x-input-error class="mt-2" :messages="$errors->get('stok')" />
        </div>
        <div>
            <x-input-label for="satuan" value="Satuan (pcs/unit/rim)" />
            <x-text-input id="satuan" name="satuan" type="text" class="mt-1 block w-full" :value="old('satuan', $barang->satuan ?? 'pcs')" required />
            <x-input-error class="mt-2" :messages="$errors->get('satuan')" />
        </div>
    </div>

    <div>
        <x-input-label for="foto" value="Foto Barang (JPG/PNG/WEBP, maks 2MB)" />
        <input id="foto" name="foto" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-600" />
        <x-input-error class="mt-2" :messages="$errors->get('foto')" />
        @if (!empty($barang?->foto))
            <div class="mt-2">
                <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-20 w-20 object-cover rounded border">
            </div>
        @endif
    </div>

    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
    </div>

    <div class="flex items-center gap-3 pt-2">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('barangs.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
    </div>
</div>
