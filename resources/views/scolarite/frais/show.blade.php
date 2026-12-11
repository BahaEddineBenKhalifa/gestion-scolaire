@extends('layouts.app')
@section('title', 'Frais de scolarité')
@section('content')
    @php($eleve = $situation->eleve)
    <x-page-heading :title="'Frais de scolarité — '.$eleve->prenom.' '.$eleve->nom" :description="'Parent(s) : '.($eleve->parents->pluck('name')->join(', ') ?: 'aucun compte parent lié')">
        <a href="{{ route('scolarite.frais.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"><x-icon name="chevron-left" class="size-4" /> Tous les élèves</a>
        @if($situation->plan)
            <a href="{{ route('scolarite.frais.encaisser', $eleve) }}" data-modal data-modal-size="lg" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700"><x-icon name="wallet" class="size-4" /> Encaisser un paiement</a>
        @endif
    </x-page-heading>

    @include('partials.situation-financiere', ['situation' => $situation])

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold">Historique des paiements</h2></div>
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3 text-right">Montant</th><th class="px-5 py-3">Mode</th><th class="px-5 py-3">Origine</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($paiements as $paiement)
                    <tr>
                        <td class="px-5 py-3 text-slate-600">{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap px-5 py-3 text-right font-semibold tabular-nums">{{ \App\Support\SituationFinanciere::montant((float) $paiement->montant) }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $paiement->mode }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $paiement->declarePar?->role === \App\Models\User::ROLE_PARENT ? 'Déclaré par '.$paiement->declarePar->name : 'Encaissé par '.($paiement->declarePar?->name ?? 'la scolarité') }}</td>
                        <td class="px-5 py-3"><x-status-badge :value="$paiement->statut" /></td>
                        <td class="whitespace-nowrap px-5 py-3 text-right"><x-icon-button :href="route('scolarite.paiements.show', $paiement)" icon="eye" label="Consulter" tone="slate" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucun paiement pour cet élève." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
@endsection
