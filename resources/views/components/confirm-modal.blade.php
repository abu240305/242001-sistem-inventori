<div
    x-data="{
        open: false,
        title: 'Konfirmasi Aksi',
        message: 'Apakah Anda yakin?',
        action: '',
        method: 'DELETE',
        confirmText: 'Ya, Lanjutkan',
        variant: 'danger'
    }"
    @open-confirm.window="
        title = $event.detail.title || 'Konfirmasi Aksi';
        message = $event.detail.message || 'Apakah Anda yakin ingin melanjutkan?';
        action = $event.detail.action || '';
        method = $event.detail.method || 'DELETE';
        confirmText = $event.detail.confirmText || 'Ya, Lanjutkan';
        variant = $event.detail.variant || 'danger';
        open = true;
    "
    @keydown.escape.window="open = false"
    x-show="open"
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 flex items-center justify-center"
    style="display: none;">
    <div class="fixed inset-0 bg-[#111111]/75" @click="open = false"></div>

    <div class="relative z-10 w-full max-w-md nb-card p-6 space-y-4">
        <div class="flex items-start justify-between gap-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] pb-3">
            <h2 class="text-base font-extrabold uppercase tracking-wider" x-text="title"></h2>
            <button type="button" @click="open = false" class="p-1 border-2 border-[#111111] dark:border-[#E6E2D8] hover:bg-[#FACC15] hover:text-[#111111]" aria-label="Tutup">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <p class="text-sm text-[#4B4B45] dark:text-[#A3A8B8]" x-text="message"></p>

        <form :action="action" method="POST" class="flex items-center justify-end gap-3 pt-2">
            @csrf
            <template x-if="method !== 'POST'">
                <input type="hidden" name="_method" :value="method">
            </template>

            <button type="button" @click="open = false" class="nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC]">
                Batal
            </button>

            <button type="submit"
                    :class="{
                        'bg-[#DC2626] text-white hover:bg-[#EF4444]': variant === 'danger',
                        'bg-[#2563EB] text-white hover:bg-[#1D4ED8]': variant === 'primary',
                        'bg-[#22C55E] text-[#111111] hover:bg-[#4ADE80]': variant === 'success',
                        'bg-[#FACC15] text-[#111111] hover:bg-[#FDE047]': variant === 'warning'
                    }"
                    class="nb-btn"
                    x-text="confirmText"></button>
        </form>
    </div>
</div>
