{{--
    En-tête de colonne. Avec `sort`, il devient un lien de tri : un clic trie en croissant, un second
    en décroissant ; la flèche indique le sens courant (modèle DentaFlow).

    <x-grid.th sort="nom">Nom</x-grid.th>   <x-grid.th align="right">Actions</x-grid.th>
--}}
@props(['sort' => null, 'align' => 'left'])

@php
    $current = request()->query('sort');
    $dir = request()->query('dir') === 'desc' ? 'desc' : 'asc';
    $isActive = $sort !== null && $current === $sort;
    $next = $isActive && $dir === 'asc' ? 'desc' : 'asc';
@endphp

<th scope="col" @if($isActive) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif
    {{ $attributes->class(['px-5 py-3', 'text-right' => $align === 'right', 'text-center' => $align === 'center']) }}>
    @if($sort)
        <a href="{{ request()->fullUrlWithQuery(['sort' => $sort, 'dir' => $next, 'page' => null]) }}"
           @class([
               'group inline-flex items-center gap-1 uppercase tracking-wider transition hover:text-slate-900',
               'flex-row-reverse' => $align === 'right',
               'text-indigo-600' => $isActive,
           ])
           title="Trier par {{ mb_strtolower(trim(strip_tags($slot))) }}">
            {{ $slot }}
            @if(! $isActive)
                <x-icon name="chevrons-up-down" class="size-3.5 opacity-40 transition group-hover:opacity-80" stroke="2" />
            @elseif($dir === 'asc')
                <x-icon name="arrow-up" class="size-3.5" stroke="2.2" />
            @else
                <x-icon name="arrow-down" class="size-3.5" stroke="2.2" />
            @endif
        </a>
    @else
        {{ $slot }}
    @endif
</th>
