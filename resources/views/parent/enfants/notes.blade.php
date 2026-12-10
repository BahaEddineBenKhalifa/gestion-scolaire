@extends('layouts.app')
@section('title', 'Notes de '.$eleve->prenom.' '.$eleve->nom)
@section('content')
    <x-page-heading :title="'Notes de '.$eleve->prenom.' '.$eleve->nom" description="Seules les notes validées par la scolarité sont affichées." />
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Évaluation ou matière…" :filters="$filtres ?? []" :total="$notes->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="evaluation">Évaluation</x-grid.th><th class="px-5 py-3">Matière</th><x-grid.th sort="date">Date</x-grid.th><x-grid.th sort="note">Résultat</x-grid.th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($notes as $note)
                    <tr><td class="px-5 py-3.5 font-medium">{{ $note->libelle }}</td><td class="px-5 py-3.5 text-slate-600">{{ $note->enseignement?->matiere?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $note->date_evaluation->format('d/m/Y') }}</td><td class="px-5 py-3.5 font-semibold">{{ $note->valeur }} / {{ $note->bareme }}</td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune note validée n’est disponible pour cet élève." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
    <a href="{{ route('parent.enfants.index') }}" class="mt-5 inline-flex font-semibold text-indigo-700">← Retour aux enfants</a>
@endsection
