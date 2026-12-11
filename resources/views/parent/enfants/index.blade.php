@extends('layouts.app')
@section('title', 'Mes enfants')
@section('content')
    <x-page-heading title="Mes enfants" description="Accédez aux informations scolaires de chaque enfant associé à votre compte." />
    <div class="grid gap-4 lg:grid-cols-2">
        @forelse($eleves as $eleve)
            <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
                <div class="flex items-start justify-between gap-3"><div><h2 class="text-lg font-semibold">{{ $eleve->prenom }} {{ $eleve->nom }}</h2><p class="mt-1 text-sm text-slate-500">{{ $eleve->classe?->nom ?? 'Classe non attribuée' }} · Matricule {{ $eleve->matricule }}</p></div><x-status-badge :value="$eleve->is_active ? 'active' : 'inactive'" /></div>
                <div class="mt-5 flex flex-wrap gap-2 text-sm">
                    <a class="rounded-lg bg-indigo-50 px-3 py-2 font-semibold text-indigo-700" href="{{ route('parent.enfants.notes', $eleve) }}">Notes</a>
                    <a class="rounded-lg bg-indigo-50 px-3 py-2 font-semibold text-indigo-700" href="{{ route('parent.enfants.emploi-du-temps', $eleve) }}">Planning</a>
                    <a class="rounded-lg bg-indigo-50 px-3 py-2 font-semibold text-indigo-700" href="{{ route('parent.enfants.presences', $eleve) }}">Présences</a>
                    <a class="rounded-lg bg-indigo-50 px-3 py-2 font-semibold text-indigo-700" href="{{ route('parent.enfants.echeancier', $eleve) }}">Frais de scolarité</a>
                </div>
            </article>
        @empty
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white"><x-empty-state message="Aucun dossier élève n’est associé à votre compte." /></div>
        @endforelse
    </div>
    @if($eleves->hasPages())
        <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card"><x-pagination :paginator="$eleves" /></div>
    @endif
@endsection
