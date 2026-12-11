@extends('layouts.app')
@section('title', 'Plans d’études')
@section('content')
    <x-page-heading title="Plans d’études" description="Frais de scolarité de chaque niveau et leurs tranches. Chaque élève suit le plan du niveau de sa classe." :action-url="route('admin.plans-etudes.create')" action-label="Ajouter un plan" action-size="2xl" />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Niveau ou libellé…" :filters="$filtres ?? []" :total="$plans->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="niveau">Niveau</x-grid.th><x-grid.th sort="libelle">Plan</x-grid.th><th class="px-5 py-3">Année</th><th class="px-5 py-3">Tranches</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3 text-right">Élèves</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($plans as $plan)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $plan->niveau }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $plan->libelle }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $plan->anneeScolaire?->libelle }}</td>
                        <td class="px-5 py-3.5"><div class="flex flex-wrap gap-1.5">@foreach($plan->tranches as $tranche)<span class="rounded-lg bg-slate-50 px-2 py-1 text-xs text-slate-600 ring-1 ring-slate-200" title="{{ $tranche->libelle }}">{{ $tranche->date_echeance->format('d/m') }} · {{ number_format((float) $tranche->montant, 0, ',', ' ') }} DT</span>@endforeach</div></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold tabular-nums">{{ number_format($plan->montantTotal(), 2, ',', ' ') }} DT</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">{{ $plan->eleves()->count() }}</td>
                        <td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('admin.plans-etudes.edit', $plan)" icon="edit" label="Modifier" modal size="2xl" /><x-delete-button :action="route('admin.plans-etudes.destroy', $plan)" confirm="Supprimer ce plan d’études ?" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-empty-state message="Aucun plan d’études : ajoutez celui de chaque niveau." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$plans" />
    </div>
@endsection
