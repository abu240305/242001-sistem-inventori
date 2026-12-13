<button {{ $attributes->merge(['type' => 'submit', 'class' => 'nb-btn bg-[#DC2626] text-white hover:bg-[#EF4444]']) }}>
    {{ $slot }}
</button>
