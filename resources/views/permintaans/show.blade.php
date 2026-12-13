<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Permintaan: {{ $permintaan->kode_permintaan }}
            </h2>
            <a href="{{ route('permintaans.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Informasi Utama --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-4">
                    <div>
                        <div class="text-xs text-gray-500">Kode Permintaan</div>
                        <div class="text-lg font-mono font-bold text-gray-900">{{ $permintaan->kode_permintaan }}</div>
                    </div>
                    <x-status-badge :status="$permintaan->status" class="text-sm px-3 py-1" />
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Pemohon</dt>
                        <dd class="font-medium text-gray-900">{{ $permintaan->user->name }} ({{ $permintaan->user->email }})</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal Permintaan</dt>
                        <dd class="text-gray-900">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Keperluan</dt>
                        <dd class="text-gray-800">{{ $permintaan->keperluan }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Berkas Pendukung</dt>
                        <dd>
                            @if ($permintaan->berkas_pendukung)
                                <a href="{{ route('permintaans.berkas', $permintaan) }}" class="text-indigo-600 hover:underline font-medium">
                                    Unduh Berkas Pendukung
                                </a>
                            @else
                                <span class="text-gray-400">Tidak ada berkas</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Catatan Verifikasi / Persetujuan</dt>
                        <dd class="text-gray-800">{{ $permintaan->catatan_verifikasi ?? '-' }}</dd>
                    </div>
                    @if ($permintaan->verifier)
                        <div>
                            <dt class="text-gray-500">Diverifikasi Oleh</dt>
                            <dd class="text-gray-800">{{ $permintaan->verifier->name }} ({{ $permintaan->verified_at?->format('d M Y H:i') }})</dd>
                        </div>
                    @endif
                    @if ($permintaan->approver)
                        <div>
                            <dt class="text-gray-500">Diputuskan Oleh</dt>
                            <dd class="text-gray-800">{{ $permintaan->approver->name }} ({{ $permintaan->approved_at?->format('d M Y H:i') }})</dd>
                        </div>
                    @endif
                    @if ($permintaan->completed_at)
                        <div>
                            <dt class="text-gray-500">Diselesaikan Pada</dt>
                            <dd class="text-gray-800">{{ $permintaan->completed_at->format('d M Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Detail Barang (Many-to-Many) --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-3">Barang yang Diminta</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-2 pr-4">Kode</th>
                                <th class="py-2 pr-4">Nama Barang</th>
                                <th class="py-2 pr-4">Kategori</th>
                                <th class="py-2 pr-4">Stok Gudang</th>
                                <th class="py-2">Jumlah Diminta</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($permintaan->barangs as $barang)
                                <tr>
                                    <td class="py-2 pr-4 font-mono text-xs">{{ $barang->kode_barang }}</td>
                                    <td class="py-2 pr-4 font-medium text-gray-900">{{ $barang->nama }}</td>
                                    <td class="py-2 pr-4 text-gray-600">{{ $barang->kategori->nama }}</td>
                                    <td class="py-2 pr-4 text-gray-600">{{ $barang->stok }} {{ $barang->satuan }}</td>
                                    <td class="py-2 font-semibold text-gray-900">{{ $barang->pivot->jumlah }} {{ $barang->satuan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Panel Aksi Workflow Berdasarkan Policy --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-md text-sm">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @can('verify', $permintaan)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-3">Tahap 1: Verifikasi Manajer</h3>
                    <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="verifikasi">
                        <div>
                            <x-input-label for="catatan_verifikasi" value="Catatan Verifikasi (Opsional)" />
                            <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>
                        <x-primary-button>Verifikasi Pengajuan</x-primary-button>
                    </form>
                </div>
            @endcan

            @can('decide', $permintaan)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-3">Tahap 2: Keputusan Persetujuan Manajer</h3>
                    <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="catatan_verifikasi" value="Catatan Persetujuan / Alasan Penolakan" />
                            <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('catatan_verifikasi', $permintaan->catatan_verifikasi) }}</textarea>
                            <x-input-error class="mt-1" :messages="$errors->get('catatan_verifikasi')" />
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" name="aksi" value="setujui" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-indigo-500">
                                Setujui Permintaan
                            </button>
                            <button type="submit" name="aksi" value="tolak" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-red-500">
                                Tolak Permintaan
                            </button>
                        </div>
                    </form>
                </div>
            @endcan

            @can('complete', $permintaan)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-2">Tahap 3: Penyerahan Barang (Admin Gudang)</h3>
                    <p class="text-sm text-gray-600 mb-3">Menyelesaikan permintaan akan otomatis mengurangi stok barang terkait secara atomik.</p>
                    <form method="POST" action="{{ route('permintaans.status', $permintaan) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="selesai">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-green-500">
                            Serahkan Barang &amp; Selesaikan
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
