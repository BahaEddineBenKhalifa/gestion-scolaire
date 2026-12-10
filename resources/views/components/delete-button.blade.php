{{-- Suppression avec confirmation stylée (voir confirmDialog dans resources/js/app.js). --}}
@props(['action', 'confirm' => 'Supprimer cet élément ?', 'label' => 'Supprimer'])

<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" {{ $attributes->merge(['class' => 'inline']) }}>
    @csrf
    @method('DELETE')
    <button type="submit" title="{{ $label }}" aria-label="{{ $label }}"
            class="inline-grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
        <x-icon name="trash" class="size-4" />
    </button>
</form>
