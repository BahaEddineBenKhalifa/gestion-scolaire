@extends('layouts.app')
@section('title', 'Frais de scolarité')
@section('content')
    <x-page-heading title="Frais de scolarité" description="Le plan d’études de chaque enfant, ce qui est payé et ce qui reste. Vous pouvez payer à votre rythme : chaque paiement validé solde les tranches dans l’ordre."
                    :action-url="route('parent.paiements.create')" action-label="Déclarer un paiement" action-size="2xl" icon="wallet">
        <a href="{{ route('parent.paiements.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Mes paiements déclarés</a>
    </x-page-heading>
    <div class="space-y-6">
        @forelse($situations as $situation)
            @include('partials.situation-financiere', ['situation' => $situation])
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white"><x-empty-state message="Aucun enfant n’est associé à votre compte." /></div>
        @endforelse
    </div>
@endsection
