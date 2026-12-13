@props(['notifications' => collect()])

@php
    $initialItems = $notifications->values();
    $initialSignature = md5($initialItems->map(fn ($item) => "{$item['id']}:{$item['status']}:{$item['updated_at']}")->implode('|'));
@endphp

<div class="relative"
     x-data="{
        open: false,
        items: @js($initialItems),
        signature: @js($initialSignature),
        pollTimer: null,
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
        async refresh(notifyOnChange = true) {
            try {
                const res = await fetch(@js(route('notifications.index')), {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store'
                });
                if (!res.ok) return;
                const payload = await res.json();
                if (notifyOnChange && payload.signature !== this.signature && payload.items.length > 0) {
                    const top = payload.items[0];
                    window.dispatchEvent(new CustomEvent('live-toast', {
                        detail: `${top.kode_permintaan}: ${top.keterangan}`
                    }));
                }
                this.items = payload.items;
                this.signature = payload.signature;
            } catch (_) {}
        }
     }"
     x-init="pollTimer = setInterval(() => refresh(true), 5000)"
     @focus.window="refresh(true)"
     @click.outside="open = false"
     @keydown.escape.window="open = false">
    <button type="button"
            @click="open = ! open; if (open) refresh(false)"
            class="relative p-2 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC] shadow-[2px_2px_0px_0px_#111111] dark:shadow-[2px_2px_0px_0px_#3B4254] hover:bg-[#FACC15] hover:text-[#111111] transition-colors"
            aria-label="Notifikasi persetujuan"
            title="Notifikasi Persetujuan (Live)">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 01-3.46 0"/>
        </svg>

        <span x-show="items.length > 0"
              x-text="items.length"
              style="display: none;"
              class="absolute -top-2 -right-2 min-w-[20px] h-5 px-1 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#DC2626] text-white text-[10px] font-mono font-extrabold flex items-center justify-center"></span>
    </button>

    <div x-show="open"
         x-transition
         class="absolute right-0 mt-2 w-80 sm:w-96 z-50 nb-card overflow-hidden"
         style="display: none;">
        <div class="px-4 py-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider">Notifikasi Aktivitas</span>
            <span class="text-[10px] font-mono font-bold px-2 py-0.5 border border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24]"
                  x-text="items.length + ' item'"></span>
        </div>

        <div class="max-h-80 overflow-y-auto divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
            <template x-for="item in items" :key="item.id + '-' + item.status">
                <button type="button"
                        @click="open = false; $dispatch('open-permintaan-detail', item.detail_url)"
                        class="w-full text-left block px-4 py-3 hover:bg-[#F4F1EA] dark:hover:bg-[#222733] transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-extrabold text-[#2563EB] dark:text-[#FACC15]" x-text="item.kode_permintaan"></span>
                        <span :class="badgeClass(item.status)" class="inline-flex items-center px-2 py-0.5 border-2 text-[10px] font-extrabold uppercase tracking-wider" x-text="item.status_label"></span>
                    </div>
                    <p class="mt-1 text-xs font-bold" x-text="item.keterangan"></p>
                    <div class="mt-1 text-[11px] font-mono text-[#4B4B45] dark:text-[#A3A8B8]">
                        <span x-text="item.pemohon"></span> &bull; <span x-text="item.waktu"></span>
                    </div>
                </button>
            </template>

            <template x-if="items.length === 0">
                <div class="px-4 py-6 text-center text-xs text-[#4B4B45] dark:text-[#A3A8B8]">
                    Tidak ada notifikasi aktivitas terbaru.
                </div>
            </template>
        </div>

        <div class="px-4 py-2.5 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-between">
            <span class="text-[10px] font-mono uppercase text-[#4B4B45] dark:text-[#A3A8B8]">Auto-sync 5 dtk</span>
            <a href="{{ route('permintaans.index') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 hover:text-[#2563EB] dark:hover:text-[#FACC15]">
                Semua Permintaan &rarr;
            </a>
        </div>
    </div>
</div>
