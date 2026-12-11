@extends('layouts.app')
@section('title', 'Notes')
@section('content')
    <x-page-heading title="Notes" description="Les notes validées par la scolarité. Une note n’apparaît ici qu’après sa validation." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Évaluation ou matière…" :filters="$filtres ?? []" :total="$notes->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr>@unless($unSeulEnfant)<th class="px-5 py-3">Enfant</th>@endunless<th class="px-5 py-3">Matière</th><x-grid.th sort="evaluation">Évaluation</x-grid.th><th class="px-5 py-3">Enseignant</th><x-grid.th sort="date">Date</x-grid.th><x-grid.th sort="note" align="right">Note</x-grid.th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($notes as $note)
                    @php($sur20 = $note->bareme > 0 ? (float) $note->valeur / (float) $note->bareme * 20 : 0)
                    <tr>
                        @unless($unSeulEnfant)<td class="px-5 py-3.5 font-medium text-slate-900">{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }}</td>@endunless
                        <td class="px-5 py-3.5 font-medium text-slate-900">{{ $note->enseignement?->matiere?->nom }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $note->libelle }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $note->enseignement?->maitre?->name ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $note->date_evaluation->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right"><span @class(['rounded-lg px-2.5 py-1 font-bold tabular-nums', 'bg-emerald-50 text-emerald-700' => $sur20 >= 10, 'bg-rose-50 text-rose-700' => $sur20 < 10])>{{ rtrim(rtrim(number_format((float) $note->valeur, 2, ',', ''), '0'), ',') }}</span> <span class="text-xs text-slate-400">/ {{ (float) $note->bareme }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune note validée pour le moment." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
@endsection
