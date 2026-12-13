<button {{ $attributes->merge(['type' => 'button', 'class' => 'nb-btn bg-white dark:bg-[#222733] text-[#111111] dark:text-[#F5F3EC] hover:bg-[#EAE5DA] dark:hover:bg-[#2C3242]']) }}>
    {{ $slot }}
</button>
