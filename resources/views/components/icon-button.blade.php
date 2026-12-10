{{-- Bouton d'action de ligne (icône + infobulle). `modal` : ouvre la cible dans la modale. --}}
@props(['href', 'icon' => 'edit', 'label', 'modal' => false, 'size' => null, 'tone' => 'indigo'])

@php
    $tones = [
        'indigo' => 'hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600',
        'slate' => 'hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800',
        'emerald' => 'hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-600',
    ];
@endphp

<a href="{{ $href }}" title="{{ $label }}" aria-label="{{ $label }}" @if($modal) data-modal @if($size) data-modal-size="{{ $size }}" @endif @endif
   {{ $attributes->merge(['class' => 'inline-grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 shadow-sm transition '.($tones[$tone] ?? $tones['indigo'])]) }}>
    <x-icon :name="$icon" class="size-4" />
</a>
