@if (session('success'))
    <div class="mb-6 nb-card-sm bg-[#BBF7D0] dark:bg-[#14532D] text-[#111111] dark:text-[#DCFCE7] px-4 py-3 text-sm font-bold flex items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 nb-card-sm bg-[#FECACA] dark:bg-[#7F1D1D] text-[#111111] dark:text-[#FEE2E2] px-4 py-3 text-sm font-bold flex items-center justify-between gap-3">
        <span>{{ session('error') }}</span>
    </div>
@endif
