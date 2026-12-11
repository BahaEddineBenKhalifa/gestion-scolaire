@extends('layouts.app')
@section('title', 'Encaisser un paiement')
@section('content')
    @php($eleve = $situation->eleve)
    @php($prochaine = $situation->prochaine())
    <x-page-heading title="Encaisser un paiement" :description="$eleve->prenom.' '.$eleve->nom.' · reste à payer '.\App\Support\SituationFinanciere::montant($situation->reste())" />
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <form data-modal-size="lg" method="POST" action="{{ route('scolarite.frais.enregistrer', $eleve) }}" class="space-y-5">
            @csrf
            @if($prochaine)
                <p class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">Prochaine tranche : <span class="font-semibold text-slate-900">{{ $prochaine['tranche']->libelle }}</span>, {{ \App\Support\SituationFinanciere::montant($prochaine['reste']) }} à régler avant le {{ $prochaine['tranche']->date_echeance->format('d/m/Y') }}. Tout montant est accepté : il solde les tranches dans l’ordre.</p>
            @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div><x-input-label for="montant" value="Montant reçu (DT)" /><x-text-input id="montant" name="montant" type="number" step="0.01" min="0.01" class="mt-1.5 block w-full" :value="old('montant')" required autofocus /><x-input-error :messages="$errors->get('montant')" class="mt-1.5" /></div>
                <div><x-input-label for="date_paiement" value="Date" /><x-text-input id="date_paiement" name="date_paiement" type="date" max="{{ today()->format('Y-m-d') }}" class="mt-1.5 block w-full" :value="old('date_paiement', today()->format('Y-m-d'))" required /><x-input-error :messages="$errors->get('date_paiement')" class="mt-1.5" /></div>
                <div class="sm:col-span-2"><x-input-label for="mode" value="Mode de paiement" /><select id="mode" name="mode" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15" required>@foreach($modes as $mode)<option value="{{ $mode }}" @selected(old('mode', 'Espèces') === $mode)>{{ $mode }}</option>@endforeach</select><x-input-error :messages="$errors->get('mode')" class="mt-1.5" /></div>
            </div>
            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('scolarite.frais.show', $eleve) }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Annuler</a><x-primary-button>Encaisser</x-primary-button></div>
        </form>
    </div>
@endsection
