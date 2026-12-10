@props(['message' => 'Aucun élément à afficher.', 'icon' => 'inbox', 'filterable' => true])

@php
    // Une grille filtrée et vide ne veut pas dire « rien d'enregistré » : on le dit, et on propose d'effacer.
    $criteria = \Illuminate\Support\Arr::except(request()->query(), ['page', 'sort', 'dir', 'per_page', 'imports_page']);
    $filtered = $filterable && collect($criteria)->filter(fn ($value) => filled($value))->isNotEmpty();
    $kept = \Illuminate\Support\Arr::only(request()->query(), ['sort', 'dir', 'per_page']);
@endphp

<div class="flex flex-col items-center justify-center px-5 py-14 text-center">
    <span class="grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 ring-1 ring-slate-200/70"><x-icon :name="$filtered ? 'search' : $icon" class="size-6" /></span>
    @if($filtered)
        <p class="mt-3 text-sm font-semibold text-slate-700">Aucun résultat ne correspond à ces critères.</p>
        <p class="mt-1 text-[0.8rem] text-slate-500">Modifiez la recherche ou les filtres pour élargir la liste.</p>
        <a href="{{ url()->current().($kept ? '?'.http_build_query($kept) : '') }}"
           class="mt-4 inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-[0.8rem] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <x-icon name="rotate" class="size-3.5" /> Effacer les filtres
        </a>
    @else
        <p class="mt-3 text-sm font-medium text-slate-500">{{ $message }}</p>
    @endif
</div>
