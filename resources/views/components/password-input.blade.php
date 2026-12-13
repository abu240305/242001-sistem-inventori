@props(['disabled' => false])

<div class="relative" x-data="{ show: false }">
    <input @disabled($disabled)
           :type="show ? 'text' : 'password'"
           {{ $attributes->except('type')->merge(['class' => 'nb-input pr-11']) }}>

    <button type="button"
            @click="show = !show"
            :aria-label="show ? 'Sembunyikan password' : 'Lihat password'"
            :title="show ? 'Sembunyikan password' : 'Lihat password'"
            class="absolute inset-y-0 right-0 px-3 flex items-center text-[#4B4B45] dark:text-[#A3A8B8] hover:text-[#111111] dark:hover:text-[#FACC15] focus:outline-none">
        <svg x-show="!show" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
        <svg x-show="show" style="display: none;" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/>
            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
            <path d="M1 1l22 22"/>
        </svg>
    </button>
</div>
