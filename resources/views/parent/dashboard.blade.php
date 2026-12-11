@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
    @php($m = fn (float $v) => \App\Support\SituationFinanciere::montant($v))
    <x-page-heading title="Bonjour {{ auth()->user()->name }}" description="Les notes, la présence et les frais de scolarité de vos enfants."
                    :action-url="route('parent.paiements.create')" action-label="Déclarer un paiement" action-size="2xl" icon="wallet">
        <a href="{{ route('parent.reclamations.create') }}" data-modal data-modal-size="xl" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 active:scale-[0.98]">
            <x-icon name="message" class="size-4 text-slate-400" /> Contacter la scolarité
        </a>
    </x-page-heading>
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Enfants suivis" :value="$eleves->count()" hint="Dossiers associés à votre compte" />
        <x-stat-card label="Reste à payer" :value="$m($reste)" :hint="$retard > 0 ? 'Dont '.$m($retard).' en retard' : 'Aucune tranche en retard'" />
        <x-stat-card label="Paiements en attente" :value="$paiementsEnAttente" hint="Déclarations en cours de vérification" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold">Mes enfants</h2><a href="{{ route('parent.enfants.index') }}" class="text-sm font-semibold text-indigo-700">Voir tous →</a></div>
            <div class="divide-y divide-slate-100">
                @forelse($eleves as $eleve)
                    @php($s = $situations[$eleve->id])
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                        <div class="min-w-0"><p class="font-medium">{{ $eleve->prenom }} {{ $eleve->nom }}</p><p class="mt-1 text-sm text-slate-500">{{ $eleve->classe?->nom ?? 'Classe non attribuée' }} · {{ $s->plan ? 'reste '.$m($s->reste()) : 'sans plan d’études' }}</p></div>
                        <div class="flex items-center gap-2 text-sm font-semibold"><x-status-badge :value="$s->etat()" /><a href="{{ route('parent.enfants.notes', $eleve) }}" class="text-indigo-700">Notes</a><span class="text-slate-300">·</span><a href="{{ route('parent.enfants.echeancier', $eleve) }}" class="text-indigo-700">Frais</a></div>
                    </div>
                @empty
                    <x-empty-state message="Aucun dossier élève n’est encore associé à votre compte." />
                @endforelse
            </div>
        </section>
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold">Dernières notes</h2><a href="{{ route('parent.notes.index') }}" class="text-sm font-semibold text-indigo-700">Toutes les notes →</a></div>
            <div class="divide-y divide-slate-100">
                @forelse($dernieresNotes as $note)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0"><p class="truncate font-medium">{{ $note->enseignement?->matiere?->nom }}</p><p class="mt-0.5 truncate text-sm text-slate-500">{{ $note->eleve?->prenom }} · {{ $note->libelle }}</p></div>
                        <span class="shrink-0 font-bold tabular-nums">{{ rtrim(rtrim(number_format((float) $note->valeur, 2, ',', ''), '0'), ',') }} <span class="text-xs font-normal text-slate-400">/ {{ (float) $note->bareme }}</span></span>
                    </div>
                @empty
                    <x-empty-state message="Aucune note validée pour le moment." />
                @endforelse
            </div>
        </section>
    </div>
@endsection
