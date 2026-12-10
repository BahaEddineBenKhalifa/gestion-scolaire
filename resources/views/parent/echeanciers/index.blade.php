@extends('layouts.app')
@section('title', 'Échéancier')
@section('content')
    <x-page-heading :title="'Échéancier de '.$eleve->prenom.' '.$eleve->nom" description="Montants dus, règlements validés et échéances." :action-url="route('parent.paiements.create')" action-label="Déclarer un paiement" />
    <div class="space-y-4">
        @forelse($echeanciers as $echeancier)
            @php($paye = (float) ($echeancier->montant_paye ?? 0))
            @php($du = (float) $echeancier->montant_du)
            <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
                <div class="flex flex-wrap items-start justify-between gap-3"><div><h2 class="font-semibold">{{ $echeancier->libelle ?? 'Échéance scolaire' }}</h2><p class="mt-1 text-sm text-slate-500">À régler avant le {{ $echeancier->date_echeance->format('d/m/Y') }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ number_format(max(0, $du - $paye), 2, ',', ' ') }} DT restant</span></div>
                <div class="mt-5 grid gap-4 sm:grid-cols-3"><div><p class="text-xs text-slate-500">Montant dû</p><p class="mt-1 font-semibold">{{ number_format($du, 2, ',', ' ') }} DT</p></div><div><p class="text-xs text-slate-500">Payé (validé)</p><p class="mt-1 font-semibold text-emerald-700">{{ number_format($paye, 2, ',', ' ') }} DT</p></div><div><p class="text-xs text-slate-500">État</p><p class="mt-1 font-semibold">{{ $paye >= $du ? 'Réglée' : 'À régler' }}</p></div></div>
                @if($echeancier->paiements->isNotEmpty())
                    <div class="mt-4 border-t border-slate-100 pt-4"><p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Déclarations associées</p><div class="flex flex-wrap gap-2">@foreach($echeancier->paiements as $paiement)<span class="rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-700">{{ $paiement->date_paiement->format('d/m/Y') }} · {{ number_format((float) $paiement->montant, 2, ',', ' ') }} DT · {{ $paiement->statut }}</span>@endforeach</div></div>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white"><x-empty-state message="Aucune échéance enregistrée pour cet élève." /></div>
        @endforelse
    </div>
    <a href="{{ route('parent.enfants.index') }}" class="mt-5 inline-flex font-semibold text-indigo-700">← Retour aux enfants</a>
@endsection
