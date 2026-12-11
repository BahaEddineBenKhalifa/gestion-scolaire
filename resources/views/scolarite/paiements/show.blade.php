@extends('layouts.app')
@section('title', 'Détail du paiement')
@section('content')
    <x-page-heading title="Détail du paiement" description="Déclaration de {{ $paiement->eleve?->prenom }} {{ $paiement->eleve?->nom }}." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <dl class="grid gap-5 sm:grid-cols-2">
            <div><dt class="text-sm text-slate-500">Montant déclaré</dt><dd class="mt-1 text-lg font-semibold">{{ number_format((float) $paiement->montant, 2, ',', ' ') }} DT</dd></div>
            <div><dt class="text-sm text-slate-500">Date de paiement</dt><dd class="mt-1 font-medium">{{ $paiement->date_paiement->format('d/m/Y') }}</dd></div>
            <div><dt class="text-sm text-slate-500">Mode de paiement</dt><dd class="mt-1 font-medium">{{ $paiement->mode }}</dd></div>
            <div><dt class="text-sm text-slate-500">Élève</dt><dd class="mt-1 font-medium"><a href="{{ route('scolarite.frais.show', $paiement->eleve_id) }}" class="text-indigo-700 hover:underline">{{ $paiement->eleve?->prenom }} {{ $paiement->eleve?->nom }} — voir ses frais de scolarité</a></dd></div>
            <div><dt class="text-sm text-slate-500">Déclaré par</dt><dd class="mt-1 font-medium">{{ $paiement->declarePar?->name ?? '—' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Statut</dt><dd class="mt-1"><x-status-badge :value="$paiement->statut" /></dd></div>
        </dl>
        @if($paiement->justificatif)
            <p class="mt-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">Le justificatif est conservé dans l’espace privé de l’application.</p>
        @endif
        @if($paiement->statut === \App\Models\Paiement::STATUT_EN_ATTENTE)
            <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
                <form method="POST" action="{{ route('scolarite.paiements.valider', $paiement) }}">@csrf @method('PATCH')<x-primary-button>Valider le paiement</x-primary-button></form>
                <form method="POST" action="{{ route('scolarite.paiements.rejeter', $paiement) }}" data-confirm="Rejeter ce paiement ?" data-confirm-title="Confirmer le rejet" data-confirm-label="Rejeter">@csrf @method('PATCH')<button class="rounded-lg border border-rose-300 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50">Rejeter</button></form>
            </div>
        @endif
    </div>
@endsection
