@extends('layouts.app')
@section('title', 'Déclarer un paiement')
@section('content')
    <x-page-heading title="Déclarer un paiement" description="Joignez le justificatif pour permettre sa vérification par la scolarité." />
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('parent.paiements.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <div><x-input-label for="eleve_id" value="Élève" /><select id="eleve_id" name="eleve_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required><option value="">Choisir un enfant</option>@foreach($eleves as $eleve)<option value="{{ $eleve->id }}" @selected((string) old('eleve_id') === (string) $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }}</option>@endforeach</select><x-input-error :messages="$errors->get('eleve_id')" class="mt-2" /></div>
                <div><x-input-label for="echeancier_id" value="Échéance liée (facultatif)" /><select id="echeancier_id" name="echeancier_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><option value="">Aucune échéance</option>@foreach($eleves as $eleve)<optgroup label="{{ $eleve->prenom }} {{ $eleve->nom }}">@foreach($eleve->echeanciers as $echeancier)<option value="{{ $echeancier->id }}" @selected((string) old('echeancier_id') === (string) $echeancier->id)>{{ $echeancier->libelle ?? 'Échéance' }} · {{ $echeancier->date_echeance->format('d/m/Y') }} · {{ number_format((float) $echeancier->montant_du, 2, ',', ' ') }} DT</option>@endforeach</optgroup>@endforeach</select><x-input-error :messages="$errors->get('echeancier_id')" class="mt-2" /><p class="mt-1 text-xs text-slate-500">Choisissez une échéance rattachée à l’enfant sélectionné.</p></div>
                <div><x-input-label for="montant" value="Montant payé (DT)" /><x-text-input id="montant" name="montant" type="number" step="0.01" min="0.01" class="mt-1 block w-full" :value="old('montant')" required /><x-input-error :messages="$errors->get('montant')" class="mt-2" /></div>
                <div><x-input-label for="date_paiement" value="Date du paiement" /><x-text-input id="date_paiement" name="date_paiement" type="date" max="{{ today()->format('Y-m-d') }}" class="mt-1 block w-full" :value="old('date_paiement', today()->format('Y-m-d'))" required /><x-input-error :messages="$errors->get('date_paiement')" class="mt-2" /></div>
                <div><x-input-label for="mode" value="Mode de paiement" /><x-text-input id="mode" name="mode" class="mt-1 block w-full" :value="old('mode')" placeholder="Espèces, virement, chèque…" maxlength="50" required /><x-input-error :messages="$errors->get('mode')" class="mt-2" /></div>
                <div><x-input-label for="justificatif" value="Justificatif (PDF ou image, 5 Mo max.)" /><input id="justificatif" name="justificatif" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="mt-1 block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:font-semibold file:text-indigo-700"><x-input-error :messages="$errors->get('justificatif')" class="mt-2" /></div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4"><a href="{{ route('parent.paiements.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Annuler</a><x-primary-button>Envoyer la déclaration</x-primary-button></div>
        </form>
    </div>
@endsection
