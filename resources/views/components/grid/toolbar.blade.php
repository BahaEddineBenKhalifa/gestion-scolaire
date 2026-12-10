{{--
    Barre d'outils d'une grille : recherche plein texte et filtres (listes déroulantes), envoyés en GET.
    Les listes appliquent le filtre dès qu'on les change ; la recherche, à la touche Entrée.
    Le tri et la taille de page en cours sont conservés ; la pagination repart de la première page.

    <x-grid.toolbar placeholder="Nom ou courriel…" :total="$utilisateurs->total()"
                    :filters="['role' => ['label' => 'Tous les rôles', 'options' => ['admin' => 'Administrateur']]]" />
--}}
@props(['placeholder' => null, 'filters' => [], 'total' => null])

@php
    $query = request()->query();
    $active = filled($query['q'] ?? null) || collect($filters)->keys()->contains(fn ($name) => filled($query[$name] ?? null));
    $kept = \Illuminate\Support\Arr::only($query, ['sort', 'dir', 'per_page']);
    $resetUrl = url()->current().($kept ? '?'.http_build_query($kept) : '');
    $selectClass = 'h-10 w-full min-w-0 rounded-xl sm:w-auto border-slate-200 bg-white py-0 pl-3 pr-9 text-[0.82rem] font-medium text-slate-700 shadow-sm transition hover:border-slate-300 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/15';
@endphp

<form method="GET" action="{{ url()->current() }}" role="search"
      class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/40 px-5 py-3.5 lg:flex-row lg:items-center">
    @foreach($kept as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach

    @if($placeholder)
        <div class="relative w-full lg:max-w-xs">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="size-4" />
            </span>
            <input type="search" name="q" value="{{ $query['q'] ?? '' }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}"
                   class="block h-10 w-full rounded-xl border-slate-200 bg-white pl-10 pr-3.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition hover:border-slate-300 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/15">
        </div>
    @endif

    @if($filters)
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <span class="hidden items-center gap-1.5 text-[0.72rem] font-semibold uppercase tracking-wider text-slate-400 lg:inline-flex">
                <x-icon name="filter" class="size-3.5" /> Filtres
            </span>
            @foreach($filters as $name => $filter)
                <select name="{{ $name }}" aria-label="{{ $filter['label'] }}" x-data x-on:change="$el.form.requestSubmit()"
                        @class([$selectClass, 'border-indigo-300! bg-indigo-50/60! text-indigo-700!' => filled($query[$name] ?? null)])>
                    <option value="">{{ $filter['label'] }}</option>
                    @foreach($filter['options'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) ($query[$name] ?? '') === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endforeach
        </div>
    @endif

    <div class="flex items-center gap-2 lg:ml-auto">
        @if($active)
            @if(! is_null($total))
                <span class="text-[0.78rem] text-slate-500">
                    <span class="font-semibold text-slate-800">{{ $total }}</span> résultat{{ $total > 1 ? 's' : '' }}
                </span>
            @endif
            <a href="{{ $resetUrl }}" class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 text-[0.78rem] font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900">
                <x-icon name="rotate" class="size-3.5" /> Réinitialiser
            </a>
        @endif
        @if($placeholder)
            <button type="submit" class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-slate-900 px-4 text-[0.78rem] font-semibold text-white shadow-sm transition hover:bg-slate-800 active:scale-[0.98]">
                <x-icon name="search" class="size-3.5" /> Rechercher
            </button>
        @endif
    </div>
</form>
