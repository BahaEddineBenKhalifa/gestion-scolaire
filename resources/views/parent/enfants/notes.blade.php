@extends('layouts.app')
@section('title', 'Notes de '.$eleve->prenom.' '.$eleve->nom)
@section('content')
    <x-page-heading :title="'Notes de '.$eleve->prenom.' '.$eleve->nom" description="Seules les notes validées par la scolarité sont affichées." />
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Évaluation</th><th class="px-5 py-3">Matière</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Résultat</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($notes as $note)
                    <tr><td class="px-5 py-4 font-medium">{{ $note->libelle }}</td><td class="px-5 py-4 text-slate-600">{{ $note->enseignement?->matiere?->nom }}</td><td class="px-5 py-4 text-slate-600">{{ $note->date_evaluation->format('d/m/Y') }}</td><td class="px-5 py-4 font-semibold">{{ $note->valeur }} / {{ $note->bareme }}</td></tr>
                @empty
                    <tr><td colspan="4"><x-empty-state message="Aucune note validée n’est disponible pour cet élève." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
    <a href="{{ route('parent.enfants.index') }}" class="mt-5 inline-flex font-semibold text-indigo-700">← Retour aux enfants</a>
@endsection
