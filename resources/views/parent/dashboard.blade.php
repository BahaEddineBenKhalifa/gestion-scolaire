@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
    <x-page-heading title="Bonjour {{ auth()->user()->name }}" description="Retrouvez les informations scolaires de vos enfants."
                    :action-url="route('parent.paiements.create')" action-label="Déclarer un paiement" action-size="2xl" icon="wallet">
        <a href="{{ route('parent.reclamations.create') }}" data-modal data-modal-size="xl" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 active:scale-[0.98]">
            <x-icon name="message" class="size-4 text-slate-400" /> Contacter la scolarité
        </a>
    </x-page-heading>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Enfants suivis" :value="$eleves->count()" hint="Dossiers associés à votre compte" />
        <x-stat-card label="Paiements en attente" :value="$paiementsEnAttente" hint="Déclarations à traiter" />
    </div>
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold">Mes enfants</h2><a href="{{ route('parent.enfants.index') }}" class="text-sm font-semibold text-indigo-700">Voir tous →</a></div>
        <div class="divide-y divide-slate-100">
            @forelse($eleves as $eleve)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5"><div><p class="font-medium">{{ $eleve->prenom }} {{ $eleve->nom }}</p><p class="mt-1 text-sm text-slate-500">{{ $eleve->classe?->nom ?? 'Classe non attribuée' }} · Matricule {{ $eleve->matricule }}</p></div><a href="{{ route('parent.enfants.notes', $eleve) }}" class="text-sm font-semibold text-indigo-700">Consulter le dossier →</a></div>
            @empty
                <x-empty-state message="Aucun dossier élève n’est encore associé à votre compte." />
            @endforelse
        </div>
    </section>
@endsection
