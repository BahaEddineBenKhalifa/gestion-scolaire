@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
    <x-page-heading title="Espace scolarité" description="Priorités de traitement et suivi administratif." />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Paiements à valider" :value="$paiementsEnAttente" hint="Déclarations de règlement" />
        <x-stat-card label="Notes à vérifier" :value="$notesEnAttente" hint="En attente de validation" />
        <x-stat-card label="Réclamations ouvertes" :value="$reclamationsOuvertes" hint="Ouvertes ou en cours" />
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <a href="{{ route('scolarite.paiements.index') }}" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card hover:border-indigo-300"><h2 class="font-semibold">Traiter les paiements</h2><p class="mt-2 text-sm text-slate-500">Examiner les justificatifs et confirmer les règlements.</p></a>
        <a href="{{ route('scolarite.notes.index') }}" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card hover:border-indigo-300"><h2 class="font-semibold">Vérifier les notes</h2><p class="mt-2 text-sm text-slate-500">Contrôler et valider les résultats saisis.</p></a>
        <a href="{{ route('scolarite.emplois-du-temps.index') }}" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card hover:border-indigo-300"><h2 class="font-semibold">Gérer le planning</h2><p class="mt-2 text-sm text-slate-500">Planifier les séances et affectations horaires.</p></a>
    </div>
@endsection
