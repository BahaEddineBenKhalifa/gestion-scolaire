{{--
    Semaine type en grille horaire (modèle de l'agenda DentaFlow) : une colonne par jour, les
    séances colorées par matière, la colonne du jour et l'heure courante marquées. Sur mobile, une
    liste par jour. Construit par App\Support\Agenda::semaine().

    <x-agenda :agenda="$agenda" :lien="fn ($seance) => route('maitre.presences.create', $seance)" lien-label="Faire l’appel" />
--}}
@props(['agenda', 'lien' => null, 'lienLabel' => null, 'vide' => 'Aucune séance planifiée.'])

@php
    $heurePx = \App\Support\Agenda::HEURE_PX;
    $nomsJours = ['lundi' => 'Lun', 'mardi' => 'Mar', 'mercredi' => 'Mer', 'jeudi' => 'Jeu', 'vendredi' => 'Ven', 'samedi' => 'Sam', 'dimanche' => 'Dim'];
@endphp

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card']) }}>
    @if($agenda['legende']->isNotEmpty())
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-slate-100 px-5 py-3 text-[0.78rem] text-slate-600">
            <span class="font-semibold text-slate-800">{{ $agenda['total'] }} séance{{ $agenda['total'] > 1 ? 's' : '' }} par semaine</span>
            <span class="h-4 w-px bg-slate-200"></span>
            @foreach($agenda['legende'] as $matiere)
                <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-full" style="background: {{ $matiere['couleur'] }}"></span>{{ $matiere['nom'] }}</span>
            @endforeach
        </div>
    @endif

    @if($agenda['total'] === 0)
        <x-empty-state :message="$vide" />
    @else
        {{-- Grille horaire (écrans moyens et larges) --}}
        <div class="hidden overflow-x-auto md:block">
            <div class="grid min-w-[52rem]" style="grid-template-columns: 4rem repeat({{ count($agenda['colonnes']) }}, minmax(0, 1fr))">
                {{-- En-têtes --}}
                <div class="sticky top-0 z-20 border-b border-slate-200 bg-white"></div>
                @foreach($agenda['colonnes'] as $colonne)
                    <div @class(['sticky top-0 z-20 border-b border-l border-slate-200 px-3 py-2.5 text-center', 'bg-indigo-50/70' => $colonne['aujourdhui'], 'bg-white' => ! $colonne['aujourdhui']])>
                        <p @class(['text-[0.7rem] font-semibold uppercase tracking-wider', 'text-indigo-600' => $colonne['aujourdhui'], 'text-slate-400' => ! $colonne['aujourdhui']])>{{ $nomsJours[$colonne['jour']] }}</p>
                        <p @class(['mx-auto mt-0.5 grid size-8 place-items-center rounded-full text-[0.95rem] font-bold', 'bg-indigo-600 text-white' => $colonne['aujourdhui'], 'text-slate-800' => ! $colonne['aujourdhui']])>{{ $colonne['date']->day }}</p>
                    </div>
                @endforeach

                {{-- Heures --}}
                <div class="relative" style="height: {{ $agenda['hauteur'] }}px">
                    @for($h = $agenda['debut']; $h < $agenda['fin']; $h++)
                        <span class="absolute right-2 -translate-y-1/2 text-[0.68rem] font-medium tabular-nums text-slate-400" style="top: {{ ($h - $agenda['debut']) * $heurePx }}px">{{ $h === $agenda['debut'] ? '' : sprintf('%02d:00', $h) }}</span>
                    @endfor
                </div>

                {{-- Jours --}}
                @foreach($agenda['colonnes'] as $colonne)
                    <div @class(['relative border-l border-slate-200', 'bg-indigo-50/30' => $colonne['aujourdhui']])
                         style="height: {{ $agenda['hauteur'] }}px; background-image: linear-gradient(#e2e8f0 1px, transparent 1px), linear-gradient(#f1f5f9 1px, transparent 1px); background-size: 100% {{ $heurePx }}px; background-position: 0 0, 0 {{ $heurePx / 2 }}px">
                        @foreach($colonne['seances'] as $s)
                            @php($url = $lien ? $lien($s['seance']) : null)
                            <{{ $url ? 'a' : 'div' }} @if($url) href="{{ $url }}" data-modal data-modal-size="2xl" @endif
                                title="{{ $s['matiere'] }} · {{ $s['horaire'] }}{{ $s['detail'] ? ' · '.$s['detail'] : '' }}{{ $s['salle'] ? ' · salle '.$s['salle'] : '' }}{{ $url && $lienLabel ? ' — '.$lienLabel : '' }}"
                                @class(['group absolute flex flex-col overflow-hidden rounded-lg border-l-4 px-2 py-1.5 shadow-sm transition', 'hover:z-10 hover:shadow-md hover:brightness-[0.97]' => $url])
                                style="top: {{ $s['top'] + 1 }}px; height: {{ $s['hauteur'] }}px; left: calc({{ $s['voie'] }} * 100% / {{ $s['voies'] }} + 3px); width: calc(100% / {{ $s['voies'] }} - 6px); background: {{ $s['fond'] }}; border-left-color: {{ $s['bordure'] }}; color: {{ $s['texte'] }}">
                                <span class="truncate text-[0.78rem] font-semibold leading-tight">{{ $s['matiere'] }}</span>
                                <span class="truncate text-[0.68rem] font-medium tabular-nums opacity-80">{{ $s['horaire'] }}</span>
                                @if($s['hauteur'] >= 56)
                                    <span class="mt-auto flex items-center justify-between gap-1 truncate text-[0.68rem] opacity-90">
                                        <span class="truncate">{{ $s['detail'] }}</span>
                                        @if($s['salle'])<span class="shrink-0 rounded bg-white/70 px-1 font-semibold">{{ $s['salle'] }}</span>@endif
                                    </span>
                                @endif
                            </{{ $url ? 'a' : 'div' }}>
                        @endforeach

                        @if($colonne['aujourdhui'] && $agenda['maintenant'] !== null)
                            <div class="pointer-events-none absolute inset-x-0 z-10" style="top: {{ $agenda['maintenant'] }}px">
                                <div class="relative h-0.5 bg-rose-500"><span class="absolute -left-1.5 -top-[5px] size-3 rounded-full bg-rose-500 ring-2 ring-white"></span></div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Liste par jour (mobile) --}}
        <div class="divide-y divide-slate-100 md:hidden">
            @foreach($agenda['colonnes'] as $colonne)
                @continue(empty($colonne['seances']))
                <div class="px-4 py-3">
                    <p @class(['text-xs font-semibold uppercase tracking-wider', 'text-indigo-600' => $colonne['aujourdhui'], 'text-slate-500' => ! $colonne['aujourdhui']])>{{ ucfirst($colonne['jour']) }} {{ $colonne['date']->day }}{{ $colonne['aujourdhui'] ? ' · aujourd’hui' : '' }}</p>
                    <div class="mt-2 space-y-2">
                        @foreach($colonne['seances'] as $s)
                            @php($url = $lien ? $lien($s['seance']) : null)
                            <{{ $url ? 'a' : 'div' }} @if($url) href="{{ $url }}" data-modal data-modal-size="2xl" @endif class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2" style="background: {{ $s['fond'] }}; border-left-color: {{ $s['bordure'] }}; color: {{ $s['texte'] }}">
                                <span class="w-24 shrink-0 text-xs font-semibold tabular-nums">{{ $s['horaire'] }}</span>
                                <span class="min-w-0"><span class="block truncate text-sm font-semibold">{{ $s['matiere'] }}</span><span class="block truncate text-xs opacity-80">{{ $s['detail'] }}{{ $s['salle'] ? ' · salle '.$s['salle'] : '' }}</span></span>
                            </{{ $url ? 'a' : 'div' }}>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
