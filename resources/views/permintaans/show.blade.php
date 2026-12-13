<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">
                Detail: {{ $permintaan->kode_permintaan }}
            </h1>
            <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        {{-- Informasi Utama --}}
        <div class="nb-card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-[#111111] dark:border-[#E6E2D8] pb-4">
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Kode Permintaan</div>
                    <div class="text-xl font-mono font-extrabold">{{ $permintaan->kode_permintaan }}</div>
                </div>
                <x-status-badge :status="$permintaan->status" class="text-sm px-3 py-1" />
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Pemohon</dt>
                    <dd class="mt-1 font-bold">{{ $permintaan->user->name }} ({{ $permintaan->user->email }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Tanggal Permintaan</dt>
                    <dd class="mt-1 font-mono">{{ $permintaan->tanggal_permintaan->format('d M Y') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Keperluan</dt>
                    <dd class="mt-1">{{ $permintaan->keperluan }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Berkas Pendukung</dt>
                    <dd class="mt-1">
                        @if ($permintaan->berkas_pendukung)
                            <a href="{{ route('permintaans.berkas', $permintaan) }}" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                Unduh Berkas Pendukung
                            </a>
                        @else
                            <span class="text-[#4B4B45] dark:text-[#A3A8B8]">Tidak ada berkas</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Catatan Verifikasi / Persetujuan</dt>
                    <dd class="mt-1">{{ $permintaan->catatan_verifikasi ?? '-' }}</dd>
                </div>
                @if ($permintaan->verifier)
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diverifikasi Oleh</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->verifier->name }} ({{ $permintaan->verified_at?->format('d M Y H:i') }})</dd>
                    </div>
                @endif
                @if ($permintaan->approver)
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diputuskan Oleh</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->approver->name }} ({{ $permintaan->approved_at?->format('d M Y H:i') }})</dd>
                    </div>
                @endif
                @if ($permintaan->completed_at)
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diselesaikan Pada</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->completed_at->format('d M Y H:i') }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Detail Barang (Many-to-Many) --}}
        <div class="nb-card overflow-hidden">
            <div class="px-5 py-3.5 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733]">
                <h2 class="text-sm font-extrabold uppercase tracking-wider">Barang yang Diminta</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm tabular-nums">
                    <thead class="nb-table-head">
                        <tr>
                            <th class="py-2.5 px-4 text-left">Kode</th>
                            <th class="py-2.5 px-4 text-left">Nama Barang</th>
                            <th class="py-2.5 px-4 text-left">Kategori</th>
                            <th class="py-2.5 px-4 text-left">Stok Gudang</th>
                            <th class="py-2.5 px-4 text-left">Jumlah Diminta</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                        @foreach ($permintaan->barangs as $barang)
                            <tr>
                                <td class="py-3 px-4 font-mono text-xs font-bold">{{ $barang->kode_barang }}</td>
                                <td class="py-3 px-4 font-bold">{{ $barang->nama }}</td>
                                <td class="py-3 px-4 text-[#4B4B45] dark:text-[#A3A8B8]">{{ $barang->kategori->nama }}</td>
                                <td class="py-3 px-4 font-mono text-xs">{{ $barang->stok }} {{ $barang->satuan }}</td>
                                <td class="py-3 px-4 font-mono font-extrabold">{{ $barang->pivot->jumlah }} {{ $barang->satuan }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Aksi Workflow Berdasarkan Policy --}}
        @if ($errors->any())
            <div class="nb-card-sm bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2] p-4 text-sm font-bold">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @can('verify', $permintaan)
            <div class="nb-card p-6">
                <h2 class="text-sm font-extrabold uppercase tracking-wider mb-3">Tahap 1: Verifikasi Manajer</h2>
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="aksi" value="verifikasi">
                    <div>
                        <x-input-label for="catatan_verifikasi" value="Catatan Verifikasi (Opsional)" />
                        <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="nb-input mt-1 block w-full"></textarea>
                    </div>
                    <x-primary-button>Verifikasi Pengajuan</x-primary-button>
                </form>
            </div>
        @endcan

        @can('decide', $permintaan)
            <div class="nb-card p-6">
                <h2 class="text-sm font-extrabold uppercase tracking-wider mb-3">Tahap 2: Keputusan Persetujuan Manajer</h2>
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <x-input-label for="catatan_verifikasi" value="Catatan Persetujuan / Alasan Penolakan" />
                        <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="nb-input mt-1 block w-full">{{ old('catatan_verifikasi', $permintaan->catatan_verifikasi) }}</textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('catatan_verifikasi')" />
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" name="aksi" value="setujui" class="nb-btn bg-[#2563EB] text-white hover:bg-[#1D4ED8]">
                            Setujui Permintaan
                        </button>
                        <button type="submit" name="aksi" value="tolak" class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                            Tolak Permintaan
                        </button>
                    </div>
                </form>
            </div>
        @endcan

        @can('complete', $permintaan)
            <div class="nb-card p-6">
                <h2 class="text-sm font-extrabold uppercase tracking-wider mb-2">Tahap 3: Penyerahan Barang (Admin Gudang)</h2>
                <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8] mb-4">Menyelesaikan permintaan akan otomatis mengurangi stok barang terkait secara atomik.</p>
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="aksi" value="selesai">
                    <button type="submit" class="nb-btn bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]">
                        Serahkan Barang &amp; Selesaikan
                    </button>
                </form>
            </div>
        @endcan
    </div>
</x-app-layout>
