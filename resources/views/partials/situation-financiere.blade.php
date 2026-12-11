{{--
    Situation financière d'un élève (App\Support\SituationFinanciere), commune à la scolarité et au parent.
    $situation : la situation ; $actions (facultatif) : boutons affichés dans l'en-tête de la carte.
--}}
@php($m = fn (float $v) => \App\Support\SituationFinanciere::montant($v))
@php($eleve = $situation->eleve)
<article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <div class="min-w-0">
            <h2 class="text-lg font-semibold text-slate-900">{{ $eleve->prenom }} {{ $eleve->nom }}</h2>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ $eleve->classe?->nom ?? 'Classe non attribuée' }} · Matricule {{ $eleve->matricule }}
                @if($situation->plan) · {{ $situation->plan->libelle }} @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-status-badge :value="$situation->etat()" />
            {{ $actions ?? '' }}
        </div>
    </header>

    @if(! $situation->plan)
        <x-empty-state message="Aucun plan d’études pour le niveau « {{ $eleve->classe?->niveau ?? '—' }} » : l’administration doit le définir." />
    @else
        <div class="grid gap-px bg-slate-100 sm:grid-cols-4">
            <div class="bg-white px-5 py-4"><p class="text-xs font-medium text-slate-500">Total de l’année</p><p class="mt-1 text-lg font-bold text-slate-900">{{ $m($situation->total) }}</p></div>
            <div class="bg-white px-5 py-4"><p class="text-xs font-medium text-slate-500">Payé (validé)</p><p class="mt-1 text-lg font-bold text-emerald-700">{{ $m($situation->paye) }}</p></div>
            <div class="bg-white px-5 py-4"><p class="text-xs font-medium text-slate-500">Reste à payer</p><p class="mt-1 text-lg font-bold text-slate-900">{{ $m($situation->reste()) }}</p></div>
            <div class="bg-white px-5 py-4"><p class="text-xs font-medium text-slate-500">Dont en retard</p><p @class(['mt-1 text-lg font-bold', 'text-rose-600' => $situation->retard > 0, 'text-slate-400' => $situation->retard <= 0])>{{ $m($situation->retard) }}</p></div>
        </div>
        <div class="px-5 pt-4">
            <div class="flex items-center gap-3 text-xs text-slate-500">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-emerald-500" style="width: {{ $situation->pourcentage() }}%"></div></div>
                <span class="font-semibold text-slate-700">{{ $situation->pourcentage() }} %</span>
            </div>
            @if($situation->enAttente > 0)
                <p class="mt-2 text-xs font-medium text-amber-700">{{ $m($situation->enAttente) }} déclaré(s) en attente de validation par la scolarité, pas encore comptés.</p>
            @endif
            @if($situation->avance() > 0)
                <p class="mt-2 text-xs font-medium text-emerald-700">Avance de {{ $m($situation->avance()) }} au-delà du plan.</p>
            @endif
        </div>
        <div class="overflow-x-auto px-5 pb-5 pt-3">
            <table class="min-w-full text-sm">
                <thead class="text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500">
                    <tr class="border-b border-slate-100"><th class="py-2 pr-4">Tranche</th><th class="py-2 pr-4">Échéance</th><th class="py-2 pr-4 text-right">Montant</th><th class="py-2 pr-4 text-right">Payé</th><th class="py-2 pr-4 text-right">Reste</th><th class="py-2 text-right">État</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($situation->tranches as $ligne)
                        <tr>
                            <td class="py-2.5 pr-4 font-medium text-slate-900">{{ $ligne['tranche']->libelle }}</td>
                            <td class="py-2.5 pr-4 text-slate-600">{{ $ligne['tranche']->date_echeance->format('d/m/Y') }}</td>
                            <td class="py-2.5 pr-4 text-right tabular-nums">{{ $m((float) $ligne['tranche']->montant) }}</td>
                            <td class="py-2.5 pr-4 text-right tabular-nums text-emerald-700">{{ $m($ligne['paye']) }}</td>
                            <td class="py-2.5 pr-4 text-right font-semibold tabular-nums">{{ $m($ligne['reste']) }}</td>
                            <td class="py-2.5 text-right"><x-status-badge :value="$ligne['etat']" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</article>
