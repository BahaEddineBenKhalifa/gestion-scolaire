@extends('layouts.app')
@section('title', 'Frais de scolarité')
@section('content')
    @php($m = fn (float $v) => \App\Support\SituationFinanciere::montant($v))
    <x-page-heading title="Frais de scolarité" description="Situation de chaque élève selon le plan d’études de son niveau. Ouvrez un élève pour encaisser un paiement." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Nom, prénom ou matricule…" :filters="$filtres ?? []" :total="$eleves->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="matricule">Matricule</x-grid.th><x-grid.th sort="eleve">Élève</x-grid.th><x-grid.th sort="classe">Classe</x-grid.th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3 text-right">Payé</th><th class="px-5 py-3 text-right">Reste</th><th class="px-5 py-3 text-right">En retard</th><th class="px-5 py-3">État</th><th class="px-5 py-3 text-right">Détail</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($eleves as $eleve)
                    @php($s = $situations[$eleve->id])
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-slate-600">{{ $eleve->matricule }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900"><a href="{{ route('scolarite.frais.show', $eleve) }}" class="hover:text-indigo-700">{{ $eleve->prenom }} {{ $eleve->nom }}</a></td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $eleve->classe?->nom ?? '—' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums">{{ $s->plan ? $m($s->total) : '—' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-emerald-700">{{ $m($s->paye) }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold tabular-nums">{{ $s->plan ? $m($s->reste()) : '—' }}</td>
                        <td @class(['whitespace-nowrap px-5 py-3.5 text-right tabular-nums', 'font-semibold text-rose-600' => $s->retard > 0, 'text-slate-400' => $s->retard <= 0])>{{ $m($s->retard) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :value="$s->etat()" /></td>
                        <td class="whitespace-nowrap px-5 py-3 text-right"><x-icon-button :href="route('scolarite.frais.show', $eleve)" icon="eye" label="Situation et encaissement" tone="slate" /></td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty-state message="Aucun élève trouvé." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$eleves" />
    </div>
@endsection
