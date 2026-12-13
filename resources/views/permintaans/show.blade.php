<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase truncate">
                Detail: {{ $permintaan->kode_permintaan }}
            </h1>
            <a href="{{ route('permintaans.index') }}" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">&larr; Kembali</a>
        </div>
    </x-slot>

    @php
        $reopenStatusModal = $errors->any() ? old('_modal') : null;
    @endphp

    <div class="max-w-4xl space-y-6"
         x-data
         x-init="
            @if ($reopenStatusModal)
                $nextTick(() => $dispatch('open-modal', @js($reopenStatusModal)));
            @endif
         ">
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

        {{-- Panel Aksi Persetujuan (Pop-up Modal Konfirmasi) --}}
        @if ($errors->any())
            <div class="nb-card-sm bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2] p-4 text-sm font-bold">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @canany(['verify', 'decide', 'complete'], $permintaan)
            <div class="nb-card p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider">Tindakan Workflow Persetujuan</h2>
                    <p class="text-xs text-[#4B4B45] dark:text-[#A3A8B8] mt-1">Klik tombol aksi untuk membuka konfirmasi pop-up.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    @can('verify', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-verifikasi')" class="nb-btn bg-[#FACC15] text-[#111111]">
                            Verifikasi Pengajuan
                        </button>
                    @endcan

                    @can('decide', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-setujui')" class="nb-btn bg-[#2563EB] text-white hover:bg-[#1D4ED8]">
                            Setujui Permintaan
                        </button>
                        <button type="button" @click="$dispatch('open-modal', 'modal-tolak')" class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                            Tolak Permintaan
                        </button>
                    @endcan

                    @can('complete', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-selesai')" class="nb-btn bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]">
                            Serahkan Barang &amp; Selesaikan
                        </button>
                    @endcan
                </div>
            </div>
        @endcanany

        {{-- Modal Konfirmasi Verifikasi --}}
        @can('verify', $permintaan)
            <x-form-modal name="modal-verifikasi" title="Konfirmasi Verifikasi Pengajuan">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-verifikasi">
                    <input type="hidden" name="aksi" value="verifikasi">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Anda akan memverifikasi pengajuan <strong>{{ $permintaan->kode_permintaan }}</strong> dari <strong>{{ $permintaan->user->name }}</strong>.
                    </p>

                    <div>
                        <x-input-label for="verif_catatan" value="Catatan Verifikasi (Opsional)" />
                        <textarea id="verif_catatan" name="catatan_verifikasi" rows="3" class="nb-input mt-1 block w-full">{{ old('catatan_verifikasi') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-primary-button>Ya, Verifikasi</x-primary-button>
                    </div>
                </form>
            </x-form-modal>
        @endcan

        {{-- Modal Konfirmasi Setujui & Tolak --}}
        @can('decide', $permintaan)
            <x-form-modal name="modal-setujui" title="Konfirmasi Persetujuan">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-setujui">
                    <input type="hidden" name="aksi" value="setujui">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Setujui permintaan <strong>{{ $permintaan->kode_permintaan }}</strong> agar Admin Gudang dapat menyerahkan barang?
                    </p>

                    <div>
                        <x-input-label for="approve_catatan" value="Catatan Persetujuan (Opsional)" />
                        <textarea id="approve_catatan" name="catatan_verifikasi" rows="3" class="nb-input mt-1 block w-full">{{ old('catatan_verifikasi', $permintaan->catatan_verifikasi) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <button type="submit" class="nb-btn bg-[#2563EB] text-white hover:bg-[#1D4ED8]">Ya, Setujui</button>
                    </div>
                </form>
            </x-form-modal>

            <x-form-modal name="modal-tolak" title="Konfirmasi Penolakan">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-tolak">
                    <input type="hidden" name="aksi" value="tolak">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Tolak permintaan <strong>{{ $permintaan->kode_permintaan }}</strong>? Alasan penolakan wajib diisi.
                    </p>

                    <div>
                        <x-input-label for="reject_catatan" value="Alasan Penolakan (Wajib)" />
                        <textarea id="reject_catatan" name="catatan_verifikasi" rows="3" class="nb-input mt-1 block w-full" required>{{ old('catatan_verifikasi') }}</textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('catatan_verifikasi')" />
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-danger-button>Ya, Tolak Permintaan</x-danger-button>
                    </div>
                </form>
            </x-form-modal>
        @endcan

        {{-- Modal Konfirmasi Serahkan Barang & Selesaikan --}}
        @can('complete', $permintaan)
            <x-form-modal name="modal-selesai" title="Konfirmasi Penyerahan Barang">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-selesai">
                    <input type="hidden" name="aksi" value="selesai">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Menyelesaikan <strong>{{ $permintaan->kode_permintaan }}</strong> akan langsung mengurangi stok barang terkait di gudang secara atomik. Lanjutkan?
                    </p>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <button type="submit" class="nb-btn bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]">Ya, Serahkan &amp; Selesaikan</button>
                    </div>
                </form>
            </x-form-modal>
        @endcan
    </div>
</x-app-layout>
