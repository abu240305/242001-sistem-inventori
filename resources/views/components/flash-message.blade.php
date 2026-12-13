@php
    $hasFlash = session('success') || session('error');
    $initialType = session()->has('error') ? 'error' : 'success';
    $initialMessage = session('success') ?? session('error') ?? '';
@endphp

<div x-data="{
        show: @js((bool) $hasFlash),
        type: @js($initialType),
        message: @js($initialMessage),
        timer: null,
        trigger(msg, kind = 'info') {
            this.message = msg;
            this.type = kind;
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 5000);
        }
     }"
     x-init="if (show) { timer = setTimeout(() => show = false, 5000); }"
     @live-toast.window="trigger($event.detail, 'info')"
     x-show="show"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-2"
     class="fixed top-20 right-4 sm:right-6 z-50 max-w-sm w-full"
     style="display: none;"
     role="status"
     aria-live="polite">
    <div :class="{
            'bg-[#BBF7D0] dark:bg-[#14532D] text-[#111111] dark:text-[#DCFCE7]': type === 'success',
            'bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2]': type === 'error',
            'bg-[#FEF08A] dark:bg-[#422006] text-[#111111] dark:text-[#FEF08A]': type === 'info'
         }"
         class="nb-card p-4 flex items-start gap-3">
        <div class="shrink-0 mt-0.5 p-1 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-[#111111] dark:text-[#F5F3EC]">
            <template x-if="type === 'success'">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </template>
            <template x-if="type === 'error'">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 9v4M12 17h.01"/>
                    <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </template>
            <template x-if="type === 'info'">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
            </template>
        </div>

        <div class="flex-1 min-w-0">
            <div class="text-xs font-mono font-extrabold uppercase tracking-wider"
                 x-text="type === 'success' ? 'Berhasil' : (type === 'error' ? 'Perhatian' : 'Notifikasi Baru')"></div>
            <p class="mt-0.5 text-sm font-bold leading-snug" x-text="message"></p>
        </div>

        <button type="button"
                @click="show = false"
                class="shrink-0 p-1 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-[#111111] dark:text-[#F5F3EC] hover:bg-[#FACC15] hover:text-[#111111]"
                aria-label="Tutup notifikasi">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
