@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
    <x-page-heading title="Bonjour {{ auth()->user()->name }}" description="Votre espace pédagogique et les priorités du jour." />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Séances aujourd’hui" :value="$seancesAujourdhui->count()" hint="Selon votre planning" />
        <x-stat-card label="Notes en attente" :value="$notesEnAttente" hint="Transmises à la scolarité" />
        <x-stat-card label="Appels effectués aujourd’hui" :value="$presencesAujourdhui" hint="Présences enregistrées" />
    </div>
    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-semibold">Mes séances aujourd’hui</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse($seancesAujourdhui as $seance)
                    <div class="flex items-center justify-between gap-4 px-5 py-4"><div><p class="font-medium">{{ substr($seance->heure_debut, 0, 5) }} – {{ substr($seance->heure_fin, 0, 5) }}</p><p class="mt-1 text-sm text-slate-500">{{ $seance->enseignement?->matiere?->nom }} · {{ $seance->enseignement?->classe?->nom }}</p></div><a class="text-sm font-semibold text-indigo-700" href="{{ route('maitre.presences.create', $seance) }}">Faire l’appel →</a></div>
                @empty
                    <x-empty-state message="Aucune séance prévue aujourd’hui." />
                @endforelse
            </div>
        </section>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-semibold">Mes affectations</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse($enseignements as $enseignement)
                    <div class="px-5 py-4"><p class="font-medium">{{ $enseignement->matiere?->nom }}</p><p class="mt-1 text-sm text-slate-500">{{ $enseignement->classe?->nom }} · {{ $enseignement->classe?->niveau }}</p></div>
                @empty
                    <x-empty-state message="Aucune affectation ne vous est rattachée." />
                @endforelse
            </div>
        </section>
    </div>
    <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('maitre.notes.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Saisir une note</a><a href="{{ route('maitre.reclamations.create') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Créer une réclamation</a></div>
@endsection
