@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[0.8rem] font-semibold text-slate-700']) }}>
    {{ $value ?? $slot }}
</label>
