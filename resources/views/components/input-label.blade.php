@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-extrabold uppercase tracking-wider text-[#111111] dark:text-[#F5F3EC] mb-1']) }}>
    {{ $value ?? $slot }}
</label>
