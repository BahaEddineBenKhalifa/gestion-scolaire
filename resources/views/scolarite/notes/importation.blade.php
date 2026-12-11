@extends('layouts.app')
@section('title', 'Détail du lot OCR')
@section('content')
    @php
        $raisons = [
            'eleve_non_reconnu_dans_la_classe' => 'Élève inconnu dans la classe',
            'matiere_non_reconnue_pour_l_enseignement' => 'Matière non rattachée',
            'cellule_speciale_ou_note_non_lisible' => 'Cellule spéciale ou illisible',
            'aucune_cellule_extraite' => 'Aucune cellule lue',
            'valeur_hors_limite' => 'Valeur hors limite',
            'bareme_non_valide' => 'Barème non valide',
            'ligne_eleve_invalide' => 'Ligne invalide',
            'aucune_note_extraite' => 'Aucune note extraite',
        ];
        $fiche = $grille['fiche'] ?? null;
        $compteurs = $grille['compteurs'] ?? null;
    @endphp

    <x-page-heading :title="$import->libelle"
                    :description="'Relevé OCR · '.($import->enseignement?->classe?->nom ?? '—').' · '.($import->enseignement?->maitre?->name ?? '—').' · évaluation du '.$import->date_evaluation->format('d/m/Y')">
        <x-status-badge :value="$import->statut" class="px-3! py-1.5!" />
        <a href="{{ route('scolarite.notes.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <x-icon name="chevron-left" class="size-4" /> Retour aux notes
        </a>
    </x-page-heading>

    @if($import->erreur)
        <section class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/80 p-5 text-sm text-rose-900 shadow-card">
            <x-icon name="alert" class="mt-0.5 size-5 text-rose-600" />
            <div>
                <h2 class="font-semibold">Erreur du service OCR</h2>
                <p class="mt-1">{{ $import->erreur['message'] ?? 'Erreur sans détail.' }}</p>
                @if(!empty($import->erreur['status']) || !empty($import->erreur['code']))
                    <p class="mt-1 text-xs">HTTP {{ $import->erreur['status'] ?? '—' }} · {{ $import->erreur['code'] ?? 'code non fourni' }}</p>
                @endif
            </div>
        </section>
    @endif

    @if($grille)
        <div x-data="releveGrid(@js($grille), {{ \App\Support\ReleveOcr::BAREME }}, @js(old('cellules')))" class="space-y-5">

            {{-- 1. La fiche lue, rapprochée de la base --------------------------------------------------- --}}
            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Enseignant de la fiche</p>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="rounded-md border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $fiche['enseignant']['id'] ?? '?????' }}</span>
                        <x-icon name="arrow-right" class="size-3.5 text-slate-300" />
                        <span class="truncate text-sm font-semibold text-slate-900">{{ $fiche['enseignant']['nom'] ?? 'inconnu' }}</span>
                    </div>
                    @if($fiche['enseignant']['correspond'] ?? false)
                        <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-emerald-700"><x-icon name="check-circle" class="size-3.5" /> Correspond à l’enseignant choisi</p>
                    @else
                        <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-amber-700"><x-icon name="alert" class="size-3.5" /> Différent de « {{ $grille['base']['enseignant'] }} »</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Classe</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $grille['base']['classe'] }}</p>
                    @if($fiche['classe'])
                        <p class="mt-1 text-sm text-slate-500" dir="rtl" lang="ar">{{ $fiche['classe'] }}</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Domaine · année</p>
                    <p class="mt-2 flex items-center gap-2 text-sm font-semibold text-slate-900">
                        <span dir="rtl" lang="ar">{{ $fiche['domaine']['label'] ?? '—' }}</span>
                        @if($fiche['domaine']['id'] ?? null)<span class="rounded-md border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-xs text-slate-600">{{ $fiche['domaine']['id'] }}</span>@endif
                    </p>
                    <p class="mt-1 text-sm text-slate-500">Année scolaire {{ $fiche['annee'] ?? '—' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Analyse</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">
                        {{ $fiche['dureeMs'] ? number_format($fiche['dureeMs'] / 1000, 0, ',', ' ').' s' : '—' }}
                        <span class="font-normal text-slate-500">· {{ $compteurs['cellules'] }} cellules lues</span>
                    </p>
                    <p class="mt-1 truncate text-xs text-slate-500" title="{{ $fiche['moteur'] }}">PaddleOCR · pipeline {{ $fiche['version'] ?? '—' }}</p>
                </div>
            </section>

            {{-- 2. Bilan de lecture ------------------------------------------------------------------- --}}
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
                @php($niveaux = [
                    ['ok', 'Lues avec certitude', $compteurs['ok'], '#3fbf7f'],
                    ['concord', 'Concordantes', $compteurs['concordant'] ?? 0, '#8cc37a'],
                    ['confirm', 'À confirmer', $compteurs['confirm'], '#e0a91c'],
                    ['check', 'À vérifier', $compteurs['check'], '#f0584b'],
                    ['error', 'Erreurs', $compteurs['error'], '#d6457a'],
                    ['empty', 'Vides', $compteurs['empty'], '#8b9ab0'],
                ])
                @php($total = max(1, array_sum(array_column($niveaux, 2))))
                <div class="flex flex-wrap items-center gap-2">
                    @foreach($niveaux as [$niveau, $libelle, $nombre])
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[0.8rem] font-semibold ring-1 ring-inset" x-bind:class="LEVEL['{{ $niveau }}'].chip">
                            <span class="size-2 rounded-full" x-bind:class="LEVEL['{{ $niveau }}'].dot"></span>{{ $nombre }} {{ $libelle }}
                        </span>
                    @endforeach
                    <span class="ml-auto inline-flex items-center gap-4 text-[0.8rem] text-slate-500">
                        <span><span class="font-semibold text-slate-800">{{ $compteurs['elevesReconnus'] }}/{{ $compteurs['eleves'] }}</span> élèves reconnus</span>
                        <span><span class="font-semibold text-slate-800">{{ $compteurs['colonnesReconnues'] }}/{{ count($grille['colonnes']) }}</span> matières rattachées</span>
                    </span>
                </div>
                <div class="mt-4 flex h-2.5 overflow-hidden rounded-full bg-slate-100">
                    @foreach($niveaux as [, $libelle, $nombre, $couleur])
                        <span style="width: {{ $nombre / $total * 100 }}%; background: {{ $couleur }}" title="{{ $nombre }} {{ $libelle }}"></span>
                    @endforeach
                </div>
            </section>

            {{-- 3. La grille, comme la fiche papier (de droite à gauche) ------------------------------ --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 xl:flex-row xl:items-center">
                    <div class="min-w-0 flex-1">
                        <h2 class="font-semibold text-slate-900">Relevé lu par l’OCR</h2>
                        <p class="mt-0.5 text-[0.8rem] text-slate-500">Vert : lecture sûre. Jaune et rouge : à regarder sur le scan. Cliquez une case pour corriger ; ce que vous ne touchez pas est enregistré tel que lu.</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <span x-show="remaining.length > 0" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3 py-2 text-[0.78rem] font-semibold text-amber-800 ring-1 ring-amber-200">
                            <span x-text="remaining.length"></span> case(s) à regarder
                        </span>
                        <span x-show="remaining.length === 0" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-2 text-[0.78rem] font-semibold text-emerald-700 ring-1 ring-emerald-200">
                            <x-icon name="check-circle" class="size-3.5" /> Tout a été regardé
                        </span>
                        <button type="button" x-show="remaining.length > 0" x-on:click="openNext()"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-3.5 py-2 text-[0.78rem] font-semibold text-white shadow-sm transition hover:bg-slate-700">
                            Case suivante <span aria-hidden="true">→</span>
                        </button>
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-[0.78rem] font-medium text-slate-600">
                            <input type="checkbox" x-model="showScans" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"> Scans
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-[0.78rem] font-medium text-slate-600">
                            <input type="checkbox" x-model="plain" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"> Comme sur papier
                        </label>
                    </div>
                </div>

                <div class="overflow-x-auto p-4" dir="rtl">
                    <table class="w-full min-w-[56rem] table-fixed border-collapse text-sm">
                        <colgroup>
                            <col class="w-52">
                            <template x-for="col in g.colonnes" x-bind:key="col.id"><col></template>
                            <col class="w-24">
                        </colgroup>
                        <thead>
                            <tr>
                                <th rowspan="2" class="sticky right-0 z-[2] border border-slate-300 bg-slate-100 px-3 py-2 text-right">
                                    <span class="block text-base font-bold text-slate-800" lang="ar">الاسم</span>
                                    <span class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500">Élève</span>
                                </th>
                                <th x-bind:colspan="g.colonnes.length" class="border border-slate-300 bg-slate-100 px-3 py-2 text-center text-[0.95rem] font-bold text-slate-800">
                                    <span lang="ar" x-text="g.fiche.domaine?.label ?? ''"></span>
                                    <span x-show="g.fiche.domaine?.id" class="mx-1.5 rounded-md border border-slate-300 bg-white px-1.5 py-0.5 font-mono text-[0.7rem] font-semibold text-slate-600" x-text="g.fiche.domaine?.id"></span>
                                </th>
                                <th rowspan="2" class="border border-slate-300 bg-slate-100 px-2 py-2 text-center text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500">Moyenne</th>
                            </tr>
                            <tr>
                                <template x-for="col in g.colonnes" x-bind:key="col.id">
                                    <th class="border border-slate-300 bg-slate-50 px-2 py-2 text-center align-top">
                                        <span class="block text-[0.85rem] font-bold leading-snug text-slate-800" lang="ar" x-text="col.label || '?'"></span>
                                        <span class="mt-1.5 flex flex-wrap items-center justify-center gap-1" dir="ltr">
                                            <span class="rounded-md border px-1.5 py-0.5 font-mono text-[0.68rem] font-semibold"
                                                  x-bind:class="col.idValid ? 'border-slate-300 bg-white text-slate-600' : 'border-rose-300 bg-rose-50 text-rose-700'"
                                                  x-bind:title="col.idConfidence ? `Identifiant lu à ${Math.round(col.idConfidence * 100)} %` : ''"
                                                  x-text="col.id + (col.idValid ? '' : ' ✗')"></span>
                                            <span class="rounded-full px-2 py-0.5 text-[0.68rem] font-semibold"
                                                  x-bind:class="col.matiere ? 'bg-indigo-50 text-indigo-700' : 'bg-rose-50 text-rose-600'"
                                                  x-text="col.matiere ?? 'non rattachée'"></span>
                                        </span>
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(row, r) in g.lignes" x-bind:key="r">
                                <tr x-bind:class="! row.eleve && 'opacity-60'">
                                    <th scope="row" class="sticky right-0 z-[1] border border-slate-300 bg-white px-3 py-2 text-right font-normal"
                                        x-bind:title="row.nameConfidence ? `Nom lu à ${Math.round(row.nameConfidence * 100)} %` : ''">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-[0.95rem] font-semibold text-slate-900" lang="ar" x-text="row.name || '?'"></span>
                                            <span class="shrink-0 rounded-md border px-1.5 py-0.5 font-mono text-[0.68rem] font-semibold"
                                                  x-bind:class="row.idValid ? 'border-slate-300 bg-slate-50 text-slate-600' : 'border-rose-300 bg-rose-50 text-rose-700'"
                                                  x-text="(row.id ?? '?????') + (row.idValid ? '' : ' ✗')"></span>
                                        </span>
                                        <span class="mt-1 flex justify-end" dir="ltr">
                                            <span x-show="row.eleve" class="inline-flex items-center gap-1 text-[0.68rem] font-medium text-emerald-700">
                                                <x-icon name="check-circle" class="size-3" /> élève reconnu
                                            </span>
                                            <span x-show="! row.eleve" class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[0.68rem] font-semibold text-rose-600">
                                                <x-icon name="x-circle" class="size-3" /> inconnu dans la classe
                                            </span>
                                        </span>
                                    </th>

                                    <template x-for="col in g.colonnes" x-bind:key="col.id">
                                        <td x-bind:id="`cell-${row.id}-${col.id}`"
                                            x-on:click="open(row, col)"
                                            x-bind:title="title(row, col)"
                                            class="relative overflow-hidden border border-slate-300 p-0 align-top transition duration-150"
                                            x-bind:class="[cellClass(row, col), mapped(row, col) ? 'cursor-pointer hover:brightness-[0.96]' : 'cursor-not-allowed', flash === key(row, col) ? 'z-10 outline-4 -outline-offset-4 outline-indigo-500' : '']">
                                            <div class="flex min-h-[5.5rem] flex-col justify-between gap-1 px-2 py-1.5" dir="ltr">
                                                <div class="flex min-h-4 items-start justify-between gap-1">
                                                    <button type="button" x-show="! plain && mapped(row, col) && state(row, col) === 'confirm'"
                                                            x-on:click.stop="confirm(row, col)" title="Confirmer cette valeur"
                                                            class="grid size-5 shrink-0 place-items-center rounded-md bg-[#946200] text-[0.7rem] font-bold text-white shadow-sm transition hover:scale-110">✓</button>
                                                    <span class="ml-auto min-w-0 truncate text-[0.6rem] font-semibold leading-tight opacity-85" x-show="! plain && state(row, col) !== 'done'" x-text="flagsText(cell(row, col))"></span>
                                                </div>
                                                <div class="text-center text-[1.05rem] font-bold tabular-nums leading-none" x-html="display(row, col)"></div>
                                                <img x-show="showScans && cell(row, col).crop" x-bind:src="cell(row, col).crop" alt=""
                                                     class="mx-auto h-7 max-w-full rounded border border-black/10 bg-white object-contain">
                                                <div class="flex items-end justify-between gap-1 text-[0.58rem] font-bold tracking-wide" x-show="! plain">
                                                    <span class="font-semibold opacity-75" x-text="state(row, col) === 'done' ? '' : confidence(cell(row, col))"></span>
                                                    <span x-text="tag(row, col)"></span>
                                                </div>
                                            </div>
                                        </td>
                                    </template>

                                    <td class="border border-slate-300 bg-slate-50 text-center text-[0.95rem] font-bold tabular-nums text-slate-800" x-text="rowAverage(row) || '—'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Légende, comme dans la visionneuse OCR --}}
                <div class="flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-100 px-5 py-3.5 text-[0.75rem] text-slate-500">
                    @foreach([
                        ['ok', 'lue avec certitude : retenue telle quelle'],
                        ['concord', 'les lecteurs concordent, confiance ≥ 20 %'],
                        ['confirm', 'confiance < 20 % ou valeur inhabituelle : ✓ si c’est juste'],
                        ['check', 'à vérifier sur le scan : valeurs candidates, la suggérée soulignée'],
                        ['error', 'aucune valeur exploitable'],
                        ['empty', 'rien d’écrit : à saisir'],
                        ['done', 'votre décision'],
                    ] as [$niveau, $texte])
                        <span class="inline-flex items-center gap-1.5">
                            <span class="inline-block h-3.5 w-5 rounded-sm border border-black/10" x-bind:class="LEVEL['{{ $niveau }}'].cell"></span>
                            <span class="font-semibold text-slate-700" x-text="LEVEL['{{ $niveau }}'].label"></span> {{ $texte }}
                        </span>
                    @endforeach
                </div>
            </section>

            {{-- 4. Enregistrement --------------------------------------------------------------------- --}}
            <form method="POST" action="{{ route('scolarite.notes.importations.valider', $import) }}"
                  x-data="{ sending: false }"
                  x-on:submit="if (! pending.length) { $event.preventDefault(); window.dispatchEvent(new CustomEvent('toast', { detail: { tone: 'warning', text: 'Toutes les notes de ce relevé sont déjà enregistrées.' } })); } else { sending = true }"
                  class="sticky bottom-4 z-20 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-pop backdrop-blur sm:flex-row sm:items-center">
                @csrf
                @method('PATCH')
                <template x-for="item in pending" x-bind:key="item.name">
                    <input type="hidden" x-bind:name="item.name" x-bind:value="item.value">
                </template>
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100"><x-icon name="clipboard-check" class="size-5" /></span>
                <div class="min-w-0 flex-1 text-sm">
                    <p class="font-semibold text-slate-900"><span x-text="envoi.items.length"></span> note(s) seront enregistrée(s)</p>
                    <p class="text-[0.8rem] text-slate-500">
                        Relisez le relevé et corrigez seulement ce qui est faux : une cellule non touchée est enregistrée avec la valeur lue par l’OCR
                        <span x-show="envoi.fromOcr > 0">(<span x-text="envoi.fromOcr"></span> dans ce cas, dont la valeur soulignée pour « Vérifier »)</span>.
                        <button type="button" x-show="envoi.missing.length > 0" x-on:click="showMissing()" class="font-medium text-[#9e1a4a] underline decoration-dotted underline-offset-2 hover:decoration-solid">
                            <span x-text="envoi.missing.length"></span> cellule(s) sans valeur ne seront pas enregistrée(s) : les saisir
                        </button>
                    </p>
                </div>
                <button type="submit" x-bind:disabled="sending"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-indigo-600/25 transition hover:bg-indigo-700 disabled:opacity-60">
                    <x-icon name="check-circle" class="size-4" stroke="2.2" />
                    <span x-text="sending ? 'Enregistrement…' : 'Valider le relevé'">Valider le relevé</span>
                </button>
            </form>

            {{-- 5. Éditeur d'une cellule ----------------------------------------------------------------- --}}
            <div x-show="editing" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" x-on:keydown.escape.window="close()">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" x-on:click="close()" x-show="editing" x-transition.opacity></div>
                <template x-if="editing">
                    <div class="relative w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-pop" x-transition role="dialog" aria-modal="true">
                        <div class="flex items-start gap-3 border-b border-slate-100 px-6 py-4">
                            <span class="mt-0.5 rounded-full px-2.5 py-1 text-[0.7rem] font-bold uppercase tracking-wide ring-1 ring-inset"
                                  x-bind:class="LEVEL[level(cell(editing.row, editing.col))].chip"
                                  x-text="LEVEL[level(cell(editing.row, editing.col))].label"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-base font-semibold text-slate-900"><span lang="ar" x-text="editing.row.name"></span> <span class="font-mono text-xs text-slate-400" x-text="editing.row.id"></span></p>
                                <p class="mt-0.5 text-[0.8rem] text-slate-500"><span lang="ar" x-text="editing.col.label"></span> · <span x-text="editing.col.matiere"></span></p>
                            </div>
                            <button type="button" x-on:click="close()" class="-mr-2 grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Fermer">
                                <x-icon name="x" class="size-4" />
                            </button>
                        </div>

                        <div class="space-y-4 px-6 py-5">
                            <p class="text-[0.8rem] text-slate-600" x-show="why(cell(editing.row, editing.col))" x-text="why(cell(editing.row, editing.col))"></p>

                            <div class="rounded-xl border border-slate-200 bg-[repeating-linear-gradient(45deg,#f8fafc_0_8px,#f1f5f9_8px_16px)] p-3">
                                <img x-show="cell(editing.row, editing.col).crop" x-bind:src="cell(editing.row, editing.col).crop" alt="Scan de la case"
                                     class="mx-auto max-h-40 w-full rounded-lg bg-white object-contain shadow-sm">
                                <p x-show="! cell(editing.row, editing.col).crop" class="py-6 text-center text-sm text-slate-400">Recadrage non disponible pour cette case.</p>
                            </div>

                            <div x-show="cell(editing.row, editing.col).readings?.length">
                                <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Lectures</p>
                                <ul class="mt-2 space-y-1.5">
                                    <template x-for="(reading, i) in cell(editing.row, editing.col).readings" x-bind:key="i">
                                        <li class="flex items-center gap-3 text-[0.8rem]">
                                            <span class="w-36 shrink-0 text-slate-500" x-text="engineName(reading.engine) + (reading.role === 'box' ? ' · case par case' : '')"></span>
                                            <span class="w-24 shrink-0 font-mono font-semibold text-slate-900" x-text="reading.text || '∅'"></span>
                                            <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                                <span class="block h-full rounded-full" x-bind:class="reading.confidence >= .85 ? 'bg-emerald-500' : (reading.confidence >= .5 ? 'bg-amber-500' : 'bg-rose-500')"
                                                      x-bind:style="`width: ${Math.round((reading.confidence ?? 0) * 100)}%`"></span>
                                            </span>
                                            <span class="w-10 shrink-0 text-right tabular-nums text-slate-500" x-text="reading.confidence !== null ? Math.round(reading.confidence * 100) + ' %' : ''"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <div x-show="cell(editing.row, editing.col).candidates?.length">
                                <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Valeurs proposées</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <template x-for="(candidate, i) in cell(editing.row, editing.col).candidates" x-bind:key="i">
                                        <button type="button" x-on:click="pick(candidate.value)"
                                                class="rounded-xl border-2 px-4 py-2 text-left transition hover:border-indigo-400 hover:bg-indigo-50"
                                                x-bind:class="candidate.suggested ? 'border-emerald-400 bg-emerald-50/60' : 'border-slate-200 bg-white'">
                                            <span class="block text-lg font-bold tabular-nums text-slate-900" x-text="fmt(candidate.value)"></span>
                                            <span class="block text-[0.68rem] font-semibold" x-bind:class="candidate.suggested ? 'text-emerald-700' : 'text-slate-400'"
                                                  x-text="candidate.suggested ? 'suggérée' : candidate.sources.map(engineName).join(', ')"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <label for="releve-draft" class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">Note retenue (sur {{ \App\Support\ReleveOcr::BAREME }})</label>
                                <input id="releve-draft" x-ref="draft" x-model="draft" x-on:keydown.enter.prevent="apply()" inputmode="decimal" autocomplete="off"
                                       x-bind:placeholder="level(cell(editing.row, editing.col)) === 'empty' ? 'Saisir la note' : 'Autre valeur'"
                                       class="mt-1.5 block w-full rounded-xl border-slate-200 px-4 py-3 text-xl font-bold tabular-nums text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">
                                <p class="mt-1.5 text-[0.8rem] font-medium text-rose-600" x-show="draftError" x-text="draftError"></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                            <span class="text-[0.75rem] text-slate-400"><kbd class="rounded border border-slate-200 bg-white px-1.5 font-sans">Entrée</kbd> retenir · <kbd class="rounded border border-slate-200 bg-white px-1.5 font-sans">Échap</kbd> fermer</span>
                            <div class="flex gap-2">
                                <button type="button" x-on:click="draft = ''; apply()" x-show="review[key(editing.row, editing.col)] && review[key(editing.row, editing.col)] !== 'saved'"
                                        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Annuler ma décision</button>
                                <button type="button" x-on:click="apply()"
                                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                                    <x-icon name="check" class="size-4" stroke="2.4" /> Retenir cette note
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- 6. Alertes de lecture --------------------------------------------------------------------- --}}
            @if(count($grille['issues']))
                <details class="group rounded-2xl border border-slate-200/80 bg-white shadow-card">
                    <summary class="flex cursor-pointer list-none items-center gap-2 px-5 py-4 font-semibold text-slate-900">
                        <x-icon name="alert" class="size-4 text-amber-500" /> Alertes de lecture ({{ count($grille['issues']) }})
                        <x-icon name="chevron-down" class="ml-auto size-4 text-slate-400 transition group-open:rotate-180" />
                    </summary>
                    <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto border-t border-slate-100 text-[0.8rem]">
                        @foreach($grille['issues'] as $issue)
                            <li class="flex cursor-pointer items-start gap-3 px-5 py-2.5 transition hover:bg-slate-50" x-on:click="focusIssue(@js(['studentId' => $issue['studentId'] ?? null, 'subjectId' => $issue['subjectId'] ?? null]))">
                                <span @class(['shrink-0 rounded-full px-2 py-0.5 text-[0.68rem] font-semibold', 'bg-rose-50 text-rose-700' => ($issue['level'] ?? '') === 'error', 'bg-amber-50 text-amber-700' => ($issue['level'] ?? '') !== 'error'])>{{ ($issue['level'] ?? '') === 'error' ? 'erreur' : 'alerte' }}</span>
                                <span class="shrink-0 font-mono text-[0.7rem] text-slate-400">{{ $issue['studentId'] ?? '' }}{{ isset($issue['subjectId']) ? ' / '.$issue['subjectId'] : '' }}</span>
                                <span class="min-w-0 text-slate-600" dir="auto">{{ $issue['message'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    @endif

    {{-- Lignes conservées hors grille : identifiants inconnus, mentions spéciales, lectures inexploitables --}}
    @if($lignesAExaminer)
        <details class="group mt-5 rounded-2xl border border-amber-200 bg-white shadow-card" @if(! $grille) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-2 px-5 py-4 font-semibold text-slate-900">
                <x-icon name="inbox" class="size-4 text-amber-500" /> Cellules non converties en note ({{ count($lignesAExaminer) }})
                <x-icon name="chevron-down" class="ml-auto size-4 text-slate-400 transition group-open:rotate-180" />
            </summary>
            <div class="overflow-x-auto border-t border-amber-100">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500">
                        <tr><th class="px-5 py-3">Ligne</th><th class="px-5 py-3">Élève (fiche)</th><th class="px-5 py-3">Matière (fiche)</th><th class="px-5 py-3">Motif</th><th class="px-5 py-3">Lecture</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($lignesAExaminer as $row)
                            @php($cell = is_array($row['cell'] ?? null) ? $row['cell'] : null)
                            <tr>
                                <td class="px-5 py-3 text-slate-500">{{ $row['row_index'] ?? '—' }}</td>
                                <td class="px-5 py-3 font-mono text-slate-700">{{ $row['student_id'] ?? '—' }}</td>
                                <td class="px-5 py-3 font-mono text-slate-700">{{ $row['subject_id'] ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <span class="font-medium text-amber-800">{{ $raisons[$row['reason'] ?? ''] ?? 'À examiner' }}</span>
                                    <span class="block text-xs text-slate-400">{{ str_replace('_', ' ', $row['reason'] ?? 'à examiner') }}</span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">
                                    @if($cell)
                                        « {{ $cell['raw'] ?? ($cell['value'] ?? '—') }} »
                                        @if(! empty($cell['flags']) && is_array($cell['flags']))<span class="block text-xs text-slate-400">{{ implode(', ', array_filter($cell['flags'], 'is_string')) }}</span>@endif
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif

    @if($extractionAffichee)
        <details class="group mt-5 rounded-2xl border border-slate-200/80 bg-white shadow-card">
            <summary class="flex cursor-pointer list-none items-center gap-2 px-5 py-4 font-semibold text-slate-900">
                <x-icon name="file" class="size-4 text-slate-400" /> Données OCR conservées
                <span class="text-[0.78rem] font-normal text-slate-400">réponse brute du service, pour l’audit</span>
                <x-icon name="chevron-down" class="ml-auto size-4 text-slate-400 transition group-open:rotate-180" />
            </summary>
            <pre class="max-h-96 overflow-auto border-t border-slate-100 bg-slate-950 p-4 text-xs leading-relaxed text-slate-200">{{ json_encode($extractionAffichee, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
        </details>
    @endif
@endsection
