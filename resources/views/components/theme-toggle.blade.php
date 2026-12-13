@props(['compact' => false])

<div x-data="{
        mode: localStorage.getItem('theme') || 'system',
        setMode(next) {
            this.mode = next;
            localStorage.setItem('theme', next);
            window.__applyInventoriTheme(next);
        }
    }"
    @inventori-theme-sync.window="mode = localStorage.getItem('theme') || 'system'"
    class="inline-flex border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#11141B] p-0.5 shadow-[2px_2px_0px_0px_#111111] dark:shadow-[2px_2px_0px_0px_#3B4254]"
    role="group"
    aria-label="Pilih tema tampilan">
    <button type="button"
            @click="setMode('light')"
            :class="mode === 'light' ? 'bg-[#FACC15] text-[#111111] font-extrabold' : 'text-[#4B4B45] dark:text-[#A3A8B8] hover:text-[#111111] dark:hover:text-[#F5F3EC]'"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs uppercase tracking-wider transition-colors"
            title="Mode Terang (Light)">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
        </svg>
        @if (! $compact)
            <span class="hidden sm:inline">Light</span>
        @endif
    </button>

    <button type="button"
            @click="setMode('dark')"
            :class="mode === 'dark' ? 'bg-[#FACC15] text-[#111111] font-extrabold' : 'text-[#4B4B45] dark:text-[#A3A8B8] hover:text-[#111111] dark:hover:text-[#F5F3EC]'"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs uppercase tracking-wider transition-colors"
            title="Mode Gelap (Dark)">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
        @if (! $compact)
            <span class="hidden sm:inline">Dark</span>
        @endif
    </button>

    <button type="button"
            @click="setMode('system')"
            :class="mode === 'system' ? 'bg-[#FACC15] text-[#111111] font-extrabold' : 'text-[#4B4B45] dark:text-[#A3A8B8] hover:text-[#111111] dark:hover:text-[#F5F3EC]'"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs uppercase tracking-wider transition-colors"
            title="Ikuti Tema Sistem">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square">
            <rect x="2" y="3" width="20" height="14"/>
            <path d="M8 21h8M12 17v4"/>
        </svg>
        @if (! $compact)
            <span class="hidden sm:inline">Sistem</span>
        @endif
    </button>
</div>
