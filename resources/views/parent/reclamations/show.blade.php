@extends('layouts.app')
@section('title', 'Détail de la réclamation')
@section('content')
    <x-page-heading title="Détail de la réclamation" />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <div class="flex flex-wrap items-start justify-between gap-3"><h2 class="text-lg font-semibold">{{ $reclamation->sujet }}</h2><x-status-badge :value="$reclamation->statut" /></div>
        <p class="mt-2 text-sm text-slate-500">Envoyée le {{ $reclamation->created_at->format('d/m/Y à H:i') }}@if($reclamation->eleve) · {{ $reclamation->eleve->prenom }} {{ $reclamation->eleve->nom }}@endif</p>
        <div class="mt-5 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">{{ $reclamation->message }}</div>
        @if($reclamation->reponse)
            <div class="mt-5 rounded-xl border border-emerald-100 bg-emerald-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Réponse de la scolarité</p><p class="mt-2 whitespace-pre-line text-sm text-emerald-900">{{ $reclamation->reponse }}</p></div>
        @else
            <p class="mt-5 text-sm text-slate-500">La scolarité n’a pas encore répondu à cette demande.</p>
        @endif
        <a href="{{ route('parent.reclamations.index') }}" class="mt-6 inline-flex font-semibold text-indigo-700">← Retour à mes réclamations</a>
    </div>
@endsection
