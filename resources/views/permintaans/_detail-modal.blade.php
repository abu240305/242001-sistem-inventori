<div
    x-data="{
        open: false,
        loading: false,
        error: '',
        data: null,
        detailUrl: @js($errors->any() ? old('_detail_url', '') : ''),
        activeAction: @js($errors->any() ? old('aksi', '') : ''),
        catatan: @js($errors->any() ? old('catatan_verifikasi', '') : ''),
        catatanPengembalian: @js($errors->any() ? old('catatan_pengembalian', '') : ''),
        showPreview: false,
        badgeClass(status) {
            const map = {
                diajukan: 'bg-[#FEF08A] text-[#111111] border-[#111111] dark:bg-[#FACC15] dark:text-[#111111] dark:border-[#E6E2D8]',
                diverifikasi: 'bg-[#BFDBFE] text-[#111111] border-[#111111] dark:bg-[#3B82F6] dark:text-white dark:border-[#E6E2D8]',
                disetujui: 'bg-[#C7D2FE] text-[#111111] border-[#111111] dark:bg-[#6366F1] dark:text-white dark:border-[#E6E2D8]',
                ditolak: 'bg-[#FECACA] text-[#111111] border-[#111111] dark:bg-[#EF4444] dark:text-white dark:border-[#E6E2D8]',
                selesai: 'bg-[#BBF7D0] text-[#111111] border-[#111111] dark:bg-[#22C55E] dark:text-[#111111] dark:border-[#E6E2D8]',
                pengajuan_pengembalian: 'bg-[#FED7AA] text-[#111111] border-[#111111] dark:bg-[#F97316] dark:text-[#111111] dark:border-[#E6E2D8]',
                dikembalikan: 'bg-[#A5F3FC] text-[#111111] border-[#111111] dark:bg-[#06B6D4] dark:text-[#111111] dark:border-[#E6E2D8]'
            };
            return map[status] || 'bg-[#E5E7EB] text-[#111111] border-[#111111]';
        },
        async fetchDetail(url, preserveAction = false) {
            this.detailUrl = url;
            this.open = true;
            this.loading = true;
            this.error = '';
            if (!preserveAction) {
                this.activeAction = '';
                this.catatan = '';
                this.catatanPengembalian = '';
                this.showPreview = false;
            }
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) throw new Error('Gagal memuat detail permintaan.');
                this.data = await res.json();
                if (!preserveAction) {
                    this.catatan = this.data.catatan_verifikasi || '';
                    this.catatanPengembalian = this.data.catatan_pengembalian || '';
                }
            } catch (e) {
                this.error = e.message || 'Terjadi kesalahan saat memuat data.';
            } finally {
                this.loading = false;
            }
        }
    }"
    x-init="
        @if ($errors->any() && old('_modal') === 'permintaan-detail' && old('_detail_url'))
            $nextTick(() => fetchDetail(@js(old('_detail_url')), true));
        @elseif (session('open_detail_url'))
            $nextTick(() => fetchDetail(@js(session('open_detail_url'))));
        @endif
    "
    @open-permintaan-detail.window="fetchDetail($event.detail)"
    @keydown.escape.window="if (showPreview) { showPreview = false } else { open = false }"
    x-show="open"
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6"
    style="display: none;">
    <div class="fixed inset-0 bg-[#111111]/75" @click="open = false"></div>

    <div class="relative z-10 max-w-3xl mx-auto nb-card p-6 space-y-5">
        <div class="flex items-center justify-between gap-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] pb-3">
            <div>
                <div class="text-[11px] font-mono font-bold uppercase text-[#4B4B45] dark:text-[#A3A8B8]">Detail Permintaan</div>
                <h2 class="text-lg font-mono font-extrabold" x-text="data ? data.kode_permintaan : 'Memuat...'"></h2>
            </div>

            <div class="flex items-center gap-3">
                <template x-if="data">
                    <span :class="badgeClass(data.status)" class="inline-flex items-center px-2.5 py-0.5 border-2 text-xs font-extrabold uppercase tracking-wider" x-text="data.status_label"></span>
                </template>
                <button type="button" @click="open = false" class="p-1.5 border-2 border-[#111111] dark:border-[#E6E2D8] hover:bg-[#FACC15] hover:text-[#111111]" aria-label="Tutup">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <template x-if="loading">
            <div class="py-10 text-center font-mono text-sm font-bold text-[#4B4B45] dark:text-[#A3A8B8]">
                Memuat detail permintaan...
            </div>
        </template>

        <template x-if="error && !loading">
            <div class="nb-card-sm bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2] p-4 text-sm font-bold" x-text="error"></div>
        </template>

        <template x-if="data && !loading">
            <div class="space-y-5">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Pemohon</dt>
                        <dd class="mt-1 font-bold" x-text="data.pemohon"></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Tanggal Permintaan</dt>
                        <dd class="mt-1 font-mono" x-text="data.tanggal_permintaan"></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Keperluan</dt>
                        <dd class="mt-1" x-text="data.keperluan"></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Berkas Pendukung</dt>
                        <dd class="mt-1">
                            <template x-if="data.berkas_url">
                                <div class="flex flex-wrap items-center gap-3">
                                    <button type="button"
                                            @click="showPreview = true"
                                            class="text-xs font-extrabold uppercase underline underline-offset-4 text-[#2563EB] dark:text-[#FACC15]">
                                        Pratinjau Berkas
                                    </button>
                                    <a :href="data.berkas_url" class="text-xs font-extrabold uppercase underline underline-offset-4">
                                        Unduh
                                    </a>
                                </div>
                            </template>
                            <template x-if="!data.berkas_url">
                                <span class="text-[#4B4B45] dark:text-[#A3A8B8]">Tidak ada berkas</span>
                            </template>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Catatan Verifikasi / Persetujuan</dt>
                        <dd class="mt-1" x-text="data.catatan_verifikasi || '-'"></dd>
                    </div>
                    <template x-if="data.verifier">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diverifikasi Oleh</dt>
                            <dd class="mt-1 font-mono text-xs" x-text="data.verifier"></dd>
                        </div>
                    </template>
                    <template x-if="data.approver">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diputuskan Oleh</dt>
                            <dd class="mt-1 font-mono text-xs" x-text="data.approver"></dd>
                        </div>
                    </template>
                    <template x-if="data.completed_at">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Diserahkan Pada</dt>
                            <dd class="mt-1 font-mono text-xs" x-text="data.completed_at"></dd>
                        </div>
                    </template>
                    <template x-if="data.return_requester">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Pengajuan Pengembalian</dt>
                            <dd class="mt-1 font-mono text-xs" x-text="data.return_requester"></dd>
                        </div>
                    </template>
                    <template x-if="data.return_confirmer">
                        <div>
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Dikonfirmasi Kembali Oleh</dt>
                            <dd class="mt-1 font-mono text-xs" x-text="data.return_confirmer"></dd>
                        </div>
                    </template>
                    <template x-if="data.catatan_pengembalian">
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-extrabold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">Catatan Pengembalian</dt>
                            <dd class="mt-1" x-text="data.catatan_pengembalian"></dd>
                        </div>
                    </template>
                </dl>

                {{-- Tabel Barang Diminta --}}
                <div class="border-2 border-[#111111] dark:border-[#E6E2D8] overflow-hidden">
                    <div class="px-4 py-2.5 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] text-xs font-extrabold uppercase tracking-wider">
                        Barang yang Diminta / Dipinjam
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm tabular-nums">
                            <thead class="nb-table-head">
                                <tr>
                                    <th class="py-2 px-3 text-left">Kode</th>
                                    <th class="py-2 px-3 text-left">Nama Barang</th>
                                    <th class="py-2 px-3 text-left">Stok</th>
                                    <th class="py-2 px-3 text-left">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
                                <template x-for="item in data.barangs" :key="item.kode_barang">
                                    <tr>
                                        <td class="py-2 px-3 font-mono text-xs font-bold whitespace-nowrap" x-text="item.kode_barang"></td>
                                        <td class="py-2 px-3 font-bold" x-text="item.nama"></td>
                                        <td class="py-2 px-3 font-mono text-xs whitespace-nowrap" x-text="item.stok + ' ' + item.satuan"></td>
                                        <td class="py-2 px-3 font-mono font-extrabold whitespace-nowrap" x-text="item.jumlah + ' ' + item.satuan"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($errors->any() && old('_modal') === 'permintaan-detail')
                    <div class="nb-card-sm bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2] p-3 text-xs font-bold">
                        @foreach ($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- Panel Aksi Workflow Persetujuan & Pengembalian --}}
                <template x-if="data.permissions.verify || data.permissions.decide || data.permissions.reject || data.permissions.complete || data.permissions.request_return || data.permissions.confirm_return">
                    <div class="border-t-2 border-[#111111] dark:border-[#E6E2D8] pt-4 space-y-3">
                        <div class="flex flex-wrap gap-2">
                            <template x-if="data.permissions.verify">
                                <button type="button" @click="activeAction = 'verifikasi'" class="nb-btn bg-[#FACC15] text-[#111111]">
                                    Verifikasi Pengajuan
                                </button>
                            </template>
                            <template x-if="data.permissions.decide">
                                <button type="button" @click="activeAction = 'setujui'" class="nb-btn bg-[#2563EB] text-white hover:bg-[#1D4ED8]">
                                    Setujui Permintaan
                                </button>
                            </template>
                            <template x-if="data.permissions.reject">
                                <button type="button" @click="activeAction = 'tolak'" class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                                    Tolak Permintaan
                                </button>
                            </template>
                            <template x-if="data.permissions.complete">
                                <button type="button" @click="activeAction = 'selesai'" class="nb-btn bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]">
                                    Serahkan Barang &amp; Selesaikan
                                </button>
                            </template>
                            <template x-if="data.permissions.request_return">
                                <button type="button" @click="activeAction = 'ajukan_pengembalian'" class="nb-btn bg-[#F97316] text-[#111111] hover:bg-[#FB923C]">
                                    Ajukan Pengembalian
                                </button>
                            </template>
                            <template x-if="data.permissions.confirm_return">
                                <button type="button" @click="activeAction = 'konfirmasi_pengembalian'" class="nb-btn bg-[#06B6D4] text-[#111111] hover:bg-[#22D3EE]">
                                    Konfirmasi Barang Kembali
                                </button>
                            </template>
                        </div>

                        <template x-if="activeAction">
                            <form method="POST" :action="data.status_url" class="bg-[#EAE5DA] dark:bg-[#222733] border-2 border-[#111111] dark:border-[#E6E2D8] p-4 space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_modal" value="permintaan-detail">
                                <input type="hidden" name="_detail_url" :value="detailUrl">
                                <input type="hidden" name="aksi" :value="activeAction">

                                <div class="text-xs font-extrabold uppercase tracking-wider">
                                    <span x-show="activeAction === 'verifikasi'">Konfirmasi Verifikasi Pengajuan</span>
                                    <span x-show="activeAction === 'setujui'">Konfirmasi Persetujuan Permintaan</span>
                                    <span x-show="activeAction === 'tolak'">Konfirmasi Penolakan Permintaan</span>
                                    <span x-show="activeAction === 'selesai'">Konfirmasi Penyerahan Barang (Stok Akan Dikurangi)</span>
                                    <span x-show="activeAction === 'ajukan_pengembalian'">Ajukan Pengembalian Barang</span>
                                    <span x-show="activeAction === 'konfirmasi_pengembalian'">Konfirmasi Pengembalian (Stok Barang Akan Dikembalikan)</span>
                                </div>

                                <template x-if="activeAction === 'verifikasi' || activeAction === 'setujui' || activeAction === 'tolak'">
                                    <div>
                                        <label class="block text-xs font-extrabold uppercase tracking-wider mb-1">
                                            <span x-text="activeAction === 'tolak' ? 'Alasan Penolakan (Wajib)' : 'Catatan (Opsional)'"></span>
                                        </label>
                                        <textarea name="catatan_verifikasi" rows="2" x-model="catatan" :required="activeAction === 'tolak'" class="nb-input block w-full"></textarea>
                                    </div>
                                </template>

                                <template x-if="activeAction === 'ajukan_pengembalian' || activeAction === 'konfirmasi_pengembalian'">
                                    <div>
                                        <label class="block text-xs font-extrabold uppercase tracking-wider mb-1">
                                            Catatan Kondisi / Pengembalian (Opsional)
                                        </label>
                                        <textarea name="catatan_pengembalian" rows="2" x-model="catatanPengembalian" class="nb-input block w-full"></textarea>
                                    </div>
                                </template>

                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="activeAction = ''" class="nb-btn bg-white dark:bg-[#181C24] text-[#111111] dark:text-[#F5F3EC]">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            :class="{
                                                'bg-[#FACC15] text-[#111111]': activeAction === 'verifikasi',
                                                'bg-[#2563EB] text-white': activeAction === 'setujui',
                                                'bg-[#DC2626] text-white': activeAction === 'tolak',
                                                'bg-[#22C55E] text-[#111111]': activeAction === 'selesai',
                                                'bg-[#F97316] text-[#111111]': activeAction === 'ajukan_pengembalian',
                                                'bg-[#06B6D4] text-[#111111]': activeAction === 'konfirmasi_pengembalian'
                                            }"
                                            class="nb-btn">
                                        Konfirmasi &amp; Proses
                                    </button>
                                </div>
                            </form>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>

    {{-- Modal Pratinjau Berkas Besar (Full Width & Tinggi 78vh) --}}
    <template x-if="showPreview && data && data.berkas_preview_url">
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6">
            <div class="fixed inset-0 bg-[#111111]/85" @click="showPreview = false"></div>

            <div class="relative z-10 w-full max-w-6xl nb-card p-4 sm:p-5 flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] pb-3">
                    <div>
                        <div class="text-[11px] font-mono font-bold uppercase text-[#4B4B45] dark:text-[#A3A8B8]">Pratinjau Berkas Pendukung</div>
                        <div class="text-sm font-mono font-extrabold" x-text="data.kode_permintaan"></div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a :href="data.berkas_preview_url" target="_blank" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">
                            Buka Tab Baru
                        </a>
                        <a :href="data.berkas_url" class="nb-btn bg-[#FACC15] text-[#111111]">
                            Unduh
                        </a>
                        <button type="button" @click="showPreview = false" class="nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]">
                            Tutup
                        </button>
                    </div>
                </div>

                <div class="w-full bg-[#EAE5DA] dark:bg-[#11141B] border-2 border-[#111111] dark:border-[#E6E2D8] flex items-center justify-center overflow-hidden" style="height: 78vh;">
                    <template x-if="data.berkas_is_image">
                        <img :src="data.berkas_preview_url" alt="Pratinjau berkas pendukung" class="max-h-full max-w-full object-contain">
                    </template>
                    <template x-if="!data.berkas_is_image">
                        <iframe :src="data.berkas_preview_url + '#view=FitH'" title="Pratinjau PDF" class="w-full h-full bg-white"></iframe>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>
