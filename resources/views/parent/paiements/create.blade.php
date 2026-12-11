@extends('layouts.app')
@section('title', 'Déclarer un paiement')
@section('content')
    <x-page-heading title="Déclarer un paiement" description="Joignez le reçu du virement ou du versement : la scolarité le vérifie puis le compte dans vos frais." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <form data-modal-size="2xl" method="POST" action="{{ route('parent.paiements.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <div><x-input-label for="eleve_id" value="Élève" /><select id="eleve_id" name="eleve_id" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required><option value="">Choisir un enfant</option>@foreach($eleves as $eleve)<option value="{{ $eleve->id }}" @selected((string) old('eleve_id', $eleveChoisi ?? ($eleves->count() === 1 ? $eleves->first()->id : null)) === (string) $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }}</option>@endforeach</select><x-input-error :messages="$errors->get('eleve_id')" class="mt-1.5" /></div>
                <div><x-input-label for="montant" value="Montant payé (DT)" /><x-text-input id="montant" name="montant" type="number" step="0.01" min="0.01" class="mt-1.5 block w-full" :value="old('montant')" required /><x-input-error :messages="$errors->get('montant')" class="mt-1.5" /></div>
                <div><x-input-label for="date_paiement" value="Date du paiement" /><x-text-input id="date_paiement" name="date_paiement" type="date" max="{{ today()->format('Y-m-d') }}" class="mt-1 block w-full" :value="old('date_paiement', today()->format('Y-m-d'))" required /><x-input-error :messages="$errors->get('date_paiement')" class="mt-1.5" /></div>
                <div><x-input-label for="mode" value="Mode de paiement" /><select id="mode" name="mode" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required>@foreach($modes as $mode)<option value="{{ $mode }}" @selected(old('mode', 'Virement') === $mode)>{{ $mode }}</option>@endforeach</select><x-input-error :messages="$errors->get('mode')" class="mt-1.5" /></div>
                <div><x-input-label for="justificatif" value="Justificatif (PDF ou image, 5 Mo max.)" /><input id="justificatif" name="justificatif" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="mt-1 block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:font-semibold file:text-indigo-700"><x-input-error :messages="$errors->get('justificatif')" class="mt-1.5" /></div>
            </div>
            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('parent.frais.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>Envoyer la déclaration</x-primary-button></div>
        </form>
    </div>
@endsection
