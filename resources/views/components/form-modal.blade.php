@props([
    'name',
    'title',
    'maxWidth' => 'lg',
])

<x-modal :name="$name" :maxWidth="$maxWidth" focusable>
    <div class="p-6 space-y-4">
        <div class="flex items-center justify-between gap-3 border-b-2 border-[#111111] dark:border-[#E6E2D8] pb-3">
            <h2 class="text-base font-extrabold uppercase tracking-wider">{{ $title }}</h2>
            <button type="button"
                    x-on:click="$dispatch('close')"
                    class="p-1 border-2 border-[#111111] dark:border-[#E6E2D8] hover:bg-[#FACC15] hover:text-[#111111]"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{ $slot }}
    </div>
</x-modal>
