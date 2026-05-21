@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-thin text-sm text-slate-300 tracking-wide']) }}>
    {{ $value ?? $slot }}
</label>

