@extends('layouts.app')
@section('title', 'Traiter une réclamation')
@section('content')
    <x-page-heading title="Traiter une réclamation" description="Consultez la demande puis mettez à jour son suivi." />
    <div class="max-w-3xl space-y-5">
        <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
            <div class="flex flex-wrap items-start justify-between gap-3"><h2 class="text-lg font-semibold">{{ $reclamation->sujet }}</h2><x-status-badge :value="$reclamation->statut" /></div>
            <p class="mt-2 text-sm text-slate-500">De {{ $reclamation->auteur?->name }} · {{ $reclamation->created_at->format('d/m/Y à H:i') }}@if($reclamation->eleve) · Élève : {{ $reclamation->eleve->prenom }} {{ $reclamation->eleve->nom }}@endif</p>
            <div class="mt-5 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">{{ $reclamation->message }}</div>
            @if($reclamation->reponse)
                <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Réponse déjà envoyée</p><p class="mt-2 whitespace-pre-line text-sm text-emerald-900">{{ $reclamation->reponse }}</p></div>
            @endif
        </section>
        <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
            <h2 class="font-semibold">Mise à jour du traitement</h2>
            <form method="POST" action="{{ route('scolarite.reclamations.traiter', $reclamation) }}" class="mt-4 space-y-5">
                @csrf @method('PATCH')
                <div><x-input-label for="statut" value="Nouveau statut" /><select id="statut" name="statut" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required>@foreach(['ouverte' => 'Ouverte', 'en_cours' => 'En cours', 'resolue' => 'Résolue', 'rejetee' => 'Rejetée'] as $value => $label)<option value="{{ $value }}" @selected(old('statut', $reclamation->statut) === $value)>{{ $label }}</option>@endforeach</select><x-input-error :messages="$errors->get('statut')" class="mt-1.5" /></div>
                <div><x-input-label for="reponse" value="Réponse à l’auteur" /><textarea id="reponse" name="reponse" rows="5" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">{{ old('reponse', $reclamation->reponse) }}</textarea><x-input-error :messages="$errors->get('reponse')" class="mt-1.5" /><p class="mt-1 text-xs text-slate-500">Une réponse est requise pour clore ou rejeter la demande.</p></div>
                <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('scolarite.reclamations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Retour</a><x-primary-button>Enregistrer le traitement</x-primary-button></div>
            </form>
        </section>
    </div>
@endsection
