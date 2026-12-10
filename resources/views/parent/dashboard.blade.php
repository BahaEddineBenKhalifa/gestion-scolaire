@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
    <x-page-heading title="Bonjour {{ auth()->user()->name }}" description="Retrouvez les informations scolaires de vos enfants." />
    <div class="grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Enfants suivis" :value="$eleves->count()" hint="Dossiers associés à votre compte" />
        <x-stat-card label="Paiements en attente" :value="$paiementsEnAttente" hint="Déclarations à traiter" />
    </div>
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h2 class="font-semibold">Mes enfants</h2><a href="{{ route('parent.enfants.index') }}" class="text-sm font-semibold text-indigo-700">Voir tous →</a></div>
        <div class="divide-y divide-slate-100">
            @forelse($eleves as $eleve)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"><div><p class="font-medium">{{ $eleve->prenom }} {{ $eleve->nom }}</p><p class="mt-1 text-sm text-slate-500">{{ $eleve->classe?->nom ?? 'Classe non attribuée' }} · Matricule {{ $eleve->matricule }}</p></div><a href="{{ route('parent.enfants.notes', $eleve) }}" class="text-sm font-semibold text-indigo-700">Consulter le dossier →</a></div>
            @empty
                <x-empty-state message="Aucun dossier élève n’est encore associé à votre compte." />
            @endforelse
        </div>
    </section>
    <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('parent.paiements.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Déclarer un paiement</a><a href="{{ route('parent.reclamations.create') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Contacter la scolarité</a></div>
@endsection
