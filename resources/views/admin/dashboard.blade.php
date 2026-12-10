@extends('layouts.app')

@section('title', 'Vue d’ensemble')

@section('content')
    <x-page-heading title="Vue d’ensemble" description="Suivez les principaux indicateurs de l’établissement." />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Utilisateurs" :value="$totalUtilisateurs" hint="Comptes de la plateforme" />
        <x-stat-card label="Élèves" :value="$totalEleves" hint="Effectif inscrit" />
        <x-stat-card label="Classes" :value="$totalClasses" hint="Groupes pédagogiques" />
        <x-stat-card label="Paiements à valider" :value="$paiementsEnAttente" hint="Déclarations en attente" />
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <h2 class="font-semibold text-slate-900">Année scolaire active</h2>
        @if($anneeActive)
            <p class="mt-2 text-sm text-slate-600">{{ $anneeActive->libelle }} · du {{ $anneeActive->date_debut->format('d/m/Y') }} au {{ $anneeActive->date_fin->format('d/m/Y') }}</p>
        @else
            <p class="mt-2 text-sm text-slate-500">Aucune année scolaire active n’a été définie.</p>
        @endif
        <div class="mt-5 flex flex-wrap gap-3">
            <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.eleves.index') }}">Gérer les élèves →</a>
            <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.classes.index') }}">Gérer les classes →</a>
            <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('admin.utilisateurs.index') }}">Gérer les comptes →</a>
        </div>
    </section>
@endsection
