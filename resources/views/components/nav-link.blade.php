@props(['active'])

@php($classes = ($active ?? false)
    ? 'shrink-0 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 md:block'
    : 'shrink-0 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 md:block')

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
