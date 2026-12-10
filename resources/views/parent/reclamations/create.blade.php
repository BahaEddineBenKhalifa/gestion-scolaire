@extends('layouts.app')
@section('title', 'Nouvelle réclamation')
@section('content')
    <x-page-heading title="Nouvelle réclamation" description="Écrivez au service de scolarité pour obtenir de l’aide." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <form data-modal-size="xl" method="POST" action="{{ route('parent.reclamations.store') }}" class="space-y-5">
            @csrf
            <div><x-input-label for="eleve_id" value="Enfant concerné (facultatif)" /><select id="eleve_id" name="eleve_id" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15"><option value="">Demande générale</option>@foreach($eleves as $eleve)<option value="{{ $eleve->id }}" @selected((string) old('eleve_id') === (string) $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }}</option>@endforeach</select><x-input-error :messages="$errors->get('eleve_id')" class="mt-1.5" /></div>
            <div><x-input-label for="sujet" value="Sujet" /><x-text-input id="sujet" name="sujet" class="mt-1.5 block w-full" :value="old('sujet')" maxlength="180" required /><x-input-error :messages="$errors->get('sujet')" class="mt-1.5" /></div>
            <div><x-input-label for="message" value="Votre message" /><textarea id="message" name="message" rows="7" maxlength="10000" required class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">{{ old('message') }}</textarea><x-input-error :messages="$errors->get('message')" class="mt-1.5" /></div>
            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('parent.reclamations.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>Envoyer la réclamation</x-primary-button></div>
        </form>
    </div>
@endsection
