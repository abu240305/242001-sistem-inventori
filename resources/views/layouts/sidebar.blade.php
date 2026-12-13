@php
    $user = Auth::user();
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 w-64 bg-white dark:bg-[#181C24] border-r-2 border-[#111111] dark:border-[#E6E2D8] flex flex-col justify-between transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Navigasi Utama">
    <div class="overflow-y-auto flex-1">
        {{-- Brand Header --}}
        <div class="h-16 px-4 border-b-2 border-[#111111] dark:border-[#E6E2D8] flex items-center justify-between bg-[#EAE5DA] dark:bg-[#222733]">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-[#111111] dark:text-[#F5F3EC]">
                <x-application-logo class="w-8 h-8 shrink-0" />
                <div class="leading-none">
                    <div class="text-sm font-extrabold tracking-tight uppercase">Inventori</div>
                    <div class="text-[10px] font-mono font-bold uppercase text-[#4B4B45] dark:text-[#A3A8B8]">Manajemen Stok</div>
                </div>
            </a>

            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1 border-2 border-[#111111] dark:border-[#E6E2D8] text-[#111111] dark:text-[#F5F3EC]" aria-label="Tutup menu">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Groups --}}
        <nav class="p-4 space-y-6">
            <div>
                <div class="px-1 mb-2 text-[11px] font-mono font-bold uppercase tracking-widest text-[#4B4B45] dark:text-[#A3A8B8]">
                    Operasional
                </div>
                <div class="space-y-1.5">
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                            <rect x="3" y="3" width="7" height="9"/>
                            <rect x="14" y="3" width="7" height="5"/>
                            <rect x="14" y="12" width="7" height="9"/>
                            <rect x="3" y="16" width="7" height="5"/>
                        </svg>
                        <span>Dashboard</span>
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('barangs.index')" :active="request()->routeIs('barangs.*')">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                            <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/>
                            <path d="M3 8l9 5 9-5M12 13v9"/>
                        </svg>
                        <span>Katalog Barang</span>
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('permintaans.index')" :active="request()->routeIs('permintaans.index', 'permintaans.create', 'permintaans.show')">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4"/>
                            <path d="M9 12h6M9 16h4"/>
                        </svg>
                        <span>Permintaan Barang</span>
                    </x-sidebar-link>

                    @if ($user->hasRole('admin', 'staff'))
                        <x-sidebar-link :href="route('permintaans.trash')" :active="request()->routeIs('permintaans.trash')">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                                <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/>
                                <path d="M10 11v5M14 11v5"/>
                            </svg>
                            <span>Trash (Arsip)</span>
                        </x-sidebar-link>
                    @endif
                </div>
            </div>

            @can('kelola-master')
                <div>
                    <div class="px-1 mb-2 text-[11px] font-mono font-bold uppercase tracking-widest text-[#4B4B45] dark:text-[#A3A8B8]">
                        Master Data
                    </div>
                    <div class="space-y-1.5">
                        <x-sidebar-link :href="route('kategoris.index')" :active="request()->routeIs('kategoris.*')">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                                <path d="M4 6h16M4 12h16M4 18h10"/>
                            </svg>
                            <span>Kategori</span>
                        </x-sidebar-link>

                        <x-sidebar-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.*')">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                                <path d="M3 7h13v10H3zM16 10h4l2 3v4h-6z"/>
                                <circle cx="7.5" cy="19" r="2"/>
                                <circle cx="18.5" cy="19" r="2"/>
                            </svg>
                            <span>Supplier</span>
                        </x-sidebar-link>
                    </div>
                </div>
            @endcan

            @can('lihat-laporan')
                <div>
                    <div class="px-1 mb-2 text-[11px] font-mono font-bold uppercase tracking-widest text-[#4B4B45] dark:text-[#A3A8B8]">
                        Pelaporan
                    </div>
                    <div class="space-y-1.5">
                        <x-sidebar-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6M8 13h8M8 17h5"/>
                            </svg>
                            <span>Laporan &amp; PDF</span>
                        </x-sidebar-link>
                    </div>
                </div>
            @endcan
        </nav>
    </div>

    {{-- User Footer Panel --}}
    <div class="p-4 border-t-2 border-[#111111] dark:border-[#E6E2D8] bg-[#EAE5DA] dark:bg-[#222733] space-y-3">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <div class="text-sm font-extrabold text-[#111111] dark:text-[#F5F3EC] truncate">{{ $user->name }}</div>
                <div class="text-xs text-[#4B4B45] dark:text-[#A3A8B8] truncate">{{ $user->email }}</div>
            </div>
            <span class="shrink-0 px-2 py-0.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#FACC15] text-[#111111] text-[10px] font-mono font-bold uppercase">
                {{ $user->role }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <button type="button"
                    @click="sidebarOpen = false; $dispatch('open-modal', 'modal-profil')"
                    class="text-center px-2 py-1.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#181C24] text-xs font-bold uppercase text-[#111111] dark:text-[#F5F3EC] hover:bg-[#FACC15] hover:text-[#111111] transition-colors">
                Profil
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full px-2 py-1.5 border-2 border-[#111111] dark:border-[#E6E2D8] bg-[#111111] dark:bg-[#DC2626] text-white text-xs font-bold uppercase hover:bg-[#DC2626] dark:hover:bg-[#EF4444] transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
