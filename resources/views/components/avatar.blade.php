{{-- Avatar à initiales, au dégradé de la marque. Tailles : xs, sm, md, lg, xl. --}}
@props(['user', 'size' => 'md'])

@php
    $name = trim((string) ($user->name ?? ''));
    $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];
    $initials = mb_strtoupper(mb_substr($parts[0], 0, 1).(count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
    $sizes = [
        'xs' => 'size-7 text-[0.65rem]',
        'sm' => 'size-9 text-xs',
        'md' => 'size-11 text-sm',
        'lg' => 'size-16 text-xl',
        'xl' => 'size-24 text-3xl',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'bg-brand-gradient inline-flex shrink-0 select-none items-center justify-center rounded-full font-bold tracking-wide text-white '.($sizes[$size] ?? $sizes['md'])]) }} aria-hidden="true">{{ $initials }}</span>
