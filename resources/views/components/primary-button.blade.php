<button {{ $attributes->merge(['type' => 'submit', 'class' => 'nb-btn bg-[#FACC15] text-[#111111] hover:bg-[#FDE047]']) }}>
    {{ $slot }}
</button>
