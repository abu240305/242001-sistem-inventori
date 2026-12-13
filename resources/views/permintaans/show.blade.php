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
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('permintaans.berkas.preview', $permintaan) }}" target="_blank" class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                    Pratinjau Berkas
                                </a>
                                <a href="{{ route('permintaans.berkas', $permintaan) }}" class="text-xs font-extrabold uppercase underline underline-offset-4">
                                    Unduh
                                </a>
                            </div>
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
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diserahkan Pada</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->completed_at->format('d M Y H:i') }}</dd>
                    </div>
                @endif
                @if ($permintaan->returnRequester)
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Pengajuan Pengembalian</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->returnRequester->name }} ({{ $permintaan->return_requested_at?->format('d M Y H:i') }})</dd>
                    </div>
                @endif
                @if ($permintaan->returnConfirmer)
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Dikonfirmasi Kembali Oleh</dt>
                        <dd class="mt-1 font-mono text-xs">{{ $permintaan->returnConfirmer->name }} ({{ $permintaan->returned_at?->format('d M Y H:i') }})</dd>
                    </div>
                @endif
                @if ($permintaan->catatan_pengembalian)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Catatan Pengembalian</dt>
                        <dd class="mt-1">{{ $permintaan->catatan_pengembalian }}</dd>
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

        @canany(['verify', 'decide', 'reject', 'complete', 'requestReturn', 'confirmReturn'], $permintaan)
            <div class="nb-card p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider">Tindakan Workflow Persetujuan &amp; Pengembalian</h2>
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
                    @endcan

                    @can('reject', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-tolak')" class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                            Tolak Permintaan
                        </button>
                    @endcan

                    @can('complete', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-selesai')" class="nb-btn bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]">
                            Serahkan Barang &amp; Selesaikan
                        </button>
                    @endcan

                    @can('requestReturn', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-ajukan-pengembalian')" class="nb-btn bg-[#F97316] text-[#111111] hover:bg-[#FB923C]">
                            Ajukan Pengembalian
                        </button>
                    @endcan

                    @can('confirmReturn', $permintaan)
                        <button type="button" @click="$dispatch('open-modal', 'modal-konfirmasi-pengembalian')" class="nb-btn bg-[#06B6D4] text-[#111111] hover:bg-[#22D3EE]">
                            Konfirmasi Barang Kembali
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
        @endcan

        @can('reject', $permintaan)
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

        {{-- Modal Pengajuan Pengembalian --}}
        @can('requestReturn', $permintaan)
            <x-form-modal name="modal-ajukan-pengembalian" title="Ajukan Pengembalian Barang">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-ajukan-pengembalian">
                    <input type="hidden" name="aksi" value="ajukan_pengembalian">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Ajukan pengembalian barang untuk transaksi <strong>{{ $permintaan->kode_permintaan }}</strong>? Admin akan memverifikasi dan mengembalikan stok gudang.
                    </p>

                    <div>
                        <x-input-label for="request_return_catatan" value="Catatan Pengembalian (Opsional)" />
                        <textarea id="request_return_catatan" name="catatan_pengembalian" rows="3" class="nb-input mt-1 block w-full">{{ old('catatan_pengembalian') }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <button type="submit" class="nb-btn bg-[#F97316] text-[#111111] hover:bg-[#FB923C]">Kirim Pengajuan Pengembalian</button>
                    </div>
                </form>
            </x-form-modal>
        @endcan

        {{-- Modal Konfirmasi Pengembalian --}}
        @can('confirmReturn', $permintaan)
            <x-form-modal name="modal-konfirmasi-pengembalian" title="Konfirmasi Pengembalian Barang">
                <form method="POST" action="{{ route('permintaans.status', $permintaan) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal" value="modal-konfirmasi-pengembalian">
                    <input type="hidden" name="aksi" value="konfirmasi_pengembalian">

                    <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]">
                        Konfirmasi barang pada <strong>{{ $permintaan->kode_permintaan }}</strong> telah diterima kembali? Stok barang di gudang akan otomatis bertambah kembali.
                    </p>

                    <div>
                        <x-input-label for="confirm_return_catatan" value="Catatan Kondisi Barang (Opsional)" />
                        <textarea id="confirm_return_catatan" name="catatan_pengembalian" rows="3" class="nb-input mt-1 block w-full">{{ old('catatan_pengembalian', $permintaan->catatan_pengembalian) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <button type="submit" class="nb-btn bg-[#06B6D4] text-[#111111] hover:bg-[#22D3EE]">Ya, Konfirmasi &amp; Kembalikan Stok</button>
                    </div>
                </form>
            </x-form-modal>
        @endcan
    </div>
</x-app-layout>
