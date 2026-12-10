@extends('layouts.app')
@section('title', 'Détail du lot OCR')
@section('content')
    <x-page-heading title="Détail du lot OCR" description="Consultez la réponse complète, les erreurs et les lignes qui nécessitent un rapprochement manuel." />
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">{{ $import->libelle }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $import->enseignement?->classe?->nom }} · {{ $import->enseignement?->matiere?->nom }} · {{ $import->date_evaluation->format('d/m/Y') }}</p>
        </div>
        <x-status-badge :value="$import->statut" />
    </div>

    @if($import->erreur)
        <section class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <h2 class="font-semibold">Erreur du service OCR</h2>
            <p class="mt-2">{{ $import->erreur['message'] ?? 'Erreur sans détail.' }}</p>
            @if(!empty($import->erreur['status']) || !empty($import->erreur['code']))
                <p class="mt-1 text-xs">HTTP {{ $import->erreur['status'] ?? '—' }} · {{ $import->erreur['code'] ?? 'code non fourni' }}</p>
            @endif
        </section>
    @endif

    <section class="mb-5 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-3.5">
            <h2 class="font-semibold text-slate-900">Notes reconnues</h2>
            <p class="mt-1 text-sm text-slate-600">Toutes les notes OCR restent en attente jusqu’à leur validation explicite.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Élève</th><th class="px-5 py-3">Note OCR</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                    @forelse($import->notes as $note)
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }} <span class="block text-xs text-slate-400">{{ $note->donnees_ocr['student_id'] ?? '' }}</span></td>
                            <td class="px-5 py-3.5">{{ $note->valeur }} / {{ $note->bareme }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :value="$note->statut" /></td>
                            <td class="px-5 py-3.5 text-right">@if($note->statut === \App\Models\Note::STATUT_EN_ATTENTE)<x-icon-button :href="route('scolarite.notes.verification', $note)" icon="clipboard-check" label="Vérifier" tone="slate" />@else<span class="text-slate-400">—</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty-state message="Aucune note n’a pu être rattachée à une cellule numérique reconnue." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mb-5 overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">
        <div class="border-b border-amber-100 px-5 py-3.5">
            <h2 class="font-semibold text-slate-900">Lignes à examiner ({{ count($lignesAExaminer) }})</h2>
            <p class="mt-1 text-sm text-slate-600">Les identifiants inconnus, marqueurs spéciaux et erreurs de lecture sont conservés sans création de note ordinaire.</p>
        </div>
        @if($lignesAExaminer)
            <div class="divide-y divide-slate-100">
                @foreach($lignesAExaminer as $row)
                    <article class="p-5">
                        <div class="flex flex-wrap gap-x-5 gap-y-1 text-sm">
                            <span><strong>Ligne :</strong> {{ $row['row_index'] ?? '—' }}</span>
                            <span><strong>Élève :</strong> {{ $row['student_id'] ?? '—' }}</span>
                            <span><strong>Matière :</strong> {{ $row['subject_id'] ?? '—' }}</span>
                            <span class="font-medium text-amber-800">{{ str_replace('_', ' ', $row['reason'] ?? 'à examiner') }}</span>
                        </div>
                        <pre class="mt-3 overflow-x-auto rounded-lg bg-slate-50 p-3 text-xs text-slate-700">{{ json_encode($row['cell'] ?? $row['row'] ?? $row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                    </article>
                @endforeach
            </div>
        @else
            <p class="px-5 py-3.5 text-sm text-emerald-800">Aucune ligne non associée.</p>
        @endif
    </section>

    @if($extractionAffichee)
        <details class="mb-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
            <summary class="cursor-pointer font-semibold text-slate-900">Données OCR conservées</summary>
            <p class="mt-3 text-sm text-slate-600">La réponse intégrale est conservée dans ce lot. Les images de recadrage sont masquées ci-dessous pour alléger l’affichage.</p>
            <pre class="mt-4 max-h-96 overflow-auto rounded-lg bg-slate-50 p-3 text-xs text-slate-700">{{ json_encode($extractionAffichee, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
        </details>
    @endif

    <a href="{{ route('scolarite.notes.index') }}" class="inline-flex rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Retour aux notes</a>
@endsection
