{{--
    Pied de grille (modèle DentaFlow) : lignes par page, plage affichée, puis première / précédente /
    pages / suivante / dernière. Le choix de lignes par page n'existe que pour la pagination principale
    (paramètre `page`) ; une seconde liste paginée sur la même page garde sa taille fixe.
--}}
@props(['paginator'])

@php
    $total = $paginator->total();
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $perPageChoice = $paginator->getPageName() === 'page';

    // Pages affichées : la première, la dernière, et une de chaque côté de la page courante.
    $pages = collect([1, $last, $current - 1, $current, $current + 1])
        ->filter(fn ($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
    $items = [];
    foreach ($pages as $i => $page) {
        if ($i > 0 && $page - $pages[$i - 1] > 1) {
            $items[] = null;
        }
        $items[] = $page;
    }

    $nav = 'grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900';
    $disabled = 'grid size-8 place-items-center rounded-lg text-slate-300 cursor-not-allowed';
@endphp

@if($total > 0)
    <nav aria-label="Pagination" class="flex flex-col items-center gap-3 border-t border-slate-100 px-5 py-3 text-[0.78rem] text-slate-500 sm:flex-row">
        @if($perPageChoice)
            <label class="flex items-center gap-2">
                <span>Afficher</span>
                <select aria-label="Lignes par page" x-data x-on:change="window.location = $el.value"
                        class="h-8 rounded-lg border-slate-200 bg-white py-0 pl-2.5 pr-8 text-[0.78rem] font-medium text-slate-700 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/15">
                    @foreach(\App\Support\DataGrid::PER_PAGE_OPTIONS as $size)
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => null]) }}" @selected($paginator->perPage() === $size)>{{ $size }}</option>
                    @endforeach
                </select>
                <span>lignes</span>
            </label>
        @endif

        <p class="sm:mx-auto">
            <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            sur <span class="font-semibold text-slate-800">{{ $total }}</span>
        </p>

        <div class="flex items-center gap-1">
            @if($paginator->onFirstPage())
                <span class="{{ $disabled }}" aria-hidden="true"><x-icon name="chevrons-left" class="size-4" /></span>
                <span class="{{ $disabled }}" aria-hidden="true"><x-icon name="chevron-left" class="size-4" /></span>
            @else
                <a href="{{ $paginator->url(1) }}" class="{{ $nav }}" aria-label="Première page"><x-icon name="chevrons-left" class="size-4" /></a>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $nav }}" aria-label="Page précédente"><x-icon name="chevron-left" class="size-4" /></a>
            @endif

            @foreach($items as $page)
                @if($page === null)
                    <span class="px-1 text-slate-400">…</span>
                @elseif($page === $current)
                    <span aria-current="page" class="grid h-8 min-w-8 place-items-center rounded-full bg-indigo-600 px-2.5 font-semibold text-white shadow-sm shadow-indigo-600/25">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="grid h-8 min-w-8 place-items-center rounded-full px-2.5 font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900" aria-label="Page {{ $page }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $nav }}" aria-label="Page suivante"><x-icon name="chevron-right" class="size-4" /></a>
                <a href="{{ $paginator->url($last) }}" class="{{ $nav }}" aria-label="Dernière page"><x-icon name="chevrons-right" class="size-4" /></a>
            @else
                <span class="{{ $disabled }}" aria-hidden="true"><x-icon name="chevron-right" class="size-4" /></span>
                <span class="{{ $disabled }}" aria-hidden="true"><x-icon name="chevrons-right" class="size-4" /></span>
            @endif
        </div>
    </nav>
@endif
