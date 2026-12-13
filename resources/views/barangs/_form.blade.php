<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="kode_barang" value="Kode Barang" />
            <x-text-input id="kode_barang" name="kode_barang" type="text" class="mt-1 block w-full font-mono" :value="old('kode_barang', $barang->kode_barang ?? '')" required />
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
            <select id="kategori_id" name="kategori_id" class="nb-input mt-1 block w-full" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(old('kategori_id', $barang->kategori_id ?? '') == $kategori->id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('kategori_id')" />
        </div>
        <div>
            <x-input-label for="supplier_id" value="Supplier" />
            <select id="supplier_id" name="supplier_id" class="nb-input mt-1 block w-full" required>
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
            <x-text-input id="stok" name="stok" type="number" min="0" class="mt-1 block w-full font-mono" :value="old('stok', $barang->stok ?? 0)" required />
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
        <input id="foto" name="foto" type="file" accept="image/*" class="nb-input mt-1 block w-full p-2 text-sm file:mr-3 file:border-2 file:border-[#111111] file:bg-[#FACC15] file:px-3 file:py-1 file:text-xs file:font-extrabold file:uppercase file:text-[#111111]" />
        <x-input-error class="mt-2" :messages="$errors->get('foto')" />
        @if (!empty($barang?->foto))
            <div class="mt-2">
                <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama }}" class="h-20 w-20 object-cover border-2 border-[#111111] dark:border-[#E6E2D8]">
            </div>
        @endif
    </div>

    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="nb-input mt-1 block w-full">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
    </div>

    <div class="flex items-center gap-3 pt-2">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('barangs.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">Batal</a>
    </div>
</div>
