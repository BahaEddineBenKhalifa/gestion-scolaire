@extends('layouts.app')

@section('title', 'Vue d’ensemble')

@section('content')
    <x-page-heading title="Vue d’ensemble" description="L’année en cours, les référentiels de l’école et l’état des frais de scolarité." />

    @php($m = fn (float $v) => \App\Support\SituationFinanciere::montant($v))
    <div class="grid gap-6 xl:grid-cols-5">
        {{-- Année scolaire active et accès rapides --}}
        <section class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card xl:col-span-3">
            <div class="flex flex-wrap items-start gap-4 bg-gradient-to-br from-indigo-600 to-violet-600 px-6 py-5 text-white">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/25"><x-icon name="calendar" class="size-6" /></span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-100">Année scolaire active</p>
                    @if($anneeActive)
                        @php($debut = $anneeActive->date_debut)
                        @php($fin = $anneeActive->date_fin)
                        @php($ecoule = now()->lt($debut) ? 0 : (now()->gt($fin) ? 100 : (int) round($debut->diffInDays(now()) / max(1, $debut->diffInDays($fin)) * 100)))
                        <p class="mt-0.5 text-2xl font-bold tracking-tight">{{ $anneeActive->libelle }}</p>
                        <p class="mt-0.5 text-sm text-indigo-100">Du {{ $debut->translatedFormat('j F Y') }} au {{ $fin->translatedFormat('j F Y') }}</p>
                        <div class="mt-4 flex items-center gap-3 text-xs font-semibold">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-white/20"><div class="h-full rounded-full bg-white" style="width: {{ $ecoule }}%"></div></div>
                            <span>{{ now()->gt($fin) ? 'Terminée' : (now()->lt($debut) ? 'À venir' : $ecoule.' % écoulés · '.(int) now()->diffInDays($fin).' jours restants') }}</span>
                        </div>
                    @else
                        <p class="mt-1 text-lg font-semibold">Aucune année active</p>
                        <a href="{{ route('admin.annees-scolaires.index') }}" class="mt-2 inline-flex text-sm font-semibold text-white underline underline-offset-4">Définir l’année scolaire →</a>
                    @endif
                </div>
            </div>
            <div class="grid flex-1 grid-cols-2 gap-px bg-slate-100 sm:grid-cols-4">
                @foreach([
                    ['Élèves', $totalEleves, 'student', route('admin.eleves.index')],
                    ['Classes', $totalClasses, 'school', route('admin.classes.index')],
                    ['Matières', $totalMatieres, 'book', route('admin.matieres.index')],
                    ['Comptes', $totalUtilisateurs, 'users', route('admin.utilisateurs.index')],
                ] as [$libelle, $nombre, $icone, $lien])
                    <a href="{{ $lien }}" class="group flex items-center gap-3 bg-white px-5 py-4 transition hover:bg-indigo-50/60">
                        <span class="grid size-10 place-items-center rounded-xl bg-slate-50 text-slate-500 ring-1 ring-slate-200 transition group-hover:bg-indigo-600 group-hover:text-white group-hover:ring-indigo-600"><x-icon :name="$icone" class="size-5" /></span>
                        <span class="min-w-0"><span class="block text-lg font-bold leading-tight text-slate-900">{{ $nombre }}</span><span class="text-xs font-medium text-slate-500 group-hover:text-indigo-700">{{ $libelle }} →</span></span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Frais de scolarité de l'établissement --}}
        <section class="flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card xl:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Frais de scolarité</h2>
                <a href="{{ route('admin.plans-etudes.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">{{ $totalPlans }} plan(s) d’études →</a>
            </div>
            @php($taux = $frais['attendu'] > 0 ? (int) min(100, round($frais['encaisse'] / $frais['attendu'] * 100)) : 0)
            <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ $m($frais['encaisse']) }}</p>
            <p class="text-sm text-slate-500">encaissés sur {{ $m($frais['attendu']) }} attendus</p>
            <div class="mt-3 flex items-center gap-3 text-xs font-semibold text-slate-600">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-emerald-500" style="width: {{ $taux }}%"></div></div>{{ $taux }} %
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-xl bg-slate-50 px-3.5 py-3"><dt class="text-xs text-slate-500">Reste à encaisser</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $m($frais['reste']) }}</dd></div>
                <div @class(['rounded-xl px-3.5 py-3', 'bg-rose-50' => $frais['retard'] > 0, 'bg-slate-50' => $frais['retard'] <= 0])><dt class="text-xs text-slate-500">En retard</dt><dd @class(['mt-0.5 font-semibold', 'text-rose-700' => $frais['retard'] > 0, 'text-slate-900' => $frais['retard'] <= 0])>{{ $m($frais['retard']) }} <span class="text-xs font-medium">· {{ $frais['elevesEnRetard'] }} élève(s)</span></dd></div>
            </dl>
            @if($frais['sansPlan'] > 0)
                <p class="mt-4 rounded-xl bg-amber-50 px-3.5 py-2.5 text-xs font-medium text-amber-800">{{ $frais['sansPlan'] }} élève(s) sans plan d’études pour leur niveau.</p>
            @endif
        </section>
    </div>
@endsection
