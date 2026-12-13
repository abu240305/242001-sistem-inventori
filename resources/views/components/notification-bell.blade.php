@props(['notifications' => collect()])

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    <button type="button"
            @click="open = ! open"
            class="relative p-2 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC] shadow-[2px_2px_0px_0px_#111111] dark:shadow-[2px_2px_0px_0px_#3B4254] hover:bg-[#FACC15] hover:text-[#111111] transition-colors"
            aria-label="Notifikasi persetujuan"
            title="Notifikasi Persetujuan">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 01-3.46 0"/>
        </svg>

        @if ($notifications->isNotEmpty())
            <span class="absolute -top-2 -right-2 min-w-[20px] h-5 px-1 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#DC2626] text-white text-[10px] font-mono font-extrabold flex items-center justify-center">
                {{ $notifications->count() }}
            </span>
        @endif
    </button>

    <div x-show="open"
         x-transition
         class="absolute right-0 mt-2 w-80 sm:w-96 z-50 nb-card overflow-hidden"
         style="display: none;">
        <div class="px-4 py-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider">Notifikasi Persetujuan</span>
            <span class="text-[10px] font-mono font-bold px-2 py-0.5 border border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24]">
                {{ $notifications->count() }} item
            </span>
        </div>

        <div class="max-h-80 overflow-y-auto divide-y-2 divide-[#111111]/15 dark:divide-[#E6E2D8]/15">
            @forelse ($notifications as $item)
                <button type="button"
                        @click="open = false; $dispatch('open-permintaan-detail', @js(route('permintaans.show', $item)))"
                        class="w-full text-left block px-4 py-3 hover:bg-[#F4F1EA] dark:hover:bg-[#222733] transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-extrabold text-[#2563EB] dark:text-[#FACC15]">{{ $item->kode_permintaan }}</span>
                        <x-status-badge :status="$item->status" />
                    </div>
                    <p class="mt-1 text-xs font-semibold line-clamp-2">{{ $item->keperluan }}</p>
                    <div class="mt-1 text-[11px] font-mono text-[#4B4B45] dark:text-[#A3A8B8]">
                        {{ $item->user->name }} &bull; {{ $item->updated_at->diffForHumans() }}
                    </div>
                </button>
            @empty
                <div class="px-4 py-6 text-center text-xs text-[#4B4B45] dark:text-[#A3A8B8]">
                    Tidak ada notifikasi persetujuan baru.
                </div>
            @endforelse
        </div>

        <div class="px-4 py-2.5 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] text-right">
            <a href="{{ route('permintaans.index') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 hover:text-[#2563EB] dark:hover:text-[#FACC15]">
                Lihat Semua Permintaan &rarr;
            </a>
        </div>
    </div>
</div>
