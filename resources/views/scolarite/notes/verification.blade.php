@extends('layouts.app')
@section('title', 'Vérifier une note')
@section('content')
    <x-page-heading title="Vérifier une note" description="Contrôlez les informations avant validation définitive." />
    <div class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <div class="mb-6 grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
            <p><span class="block text-xs uppercase tracking-wide text-slate-500">Élève</span><strong>{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }}</strong></p>
            <p><span class="block text-xs uppercase tracking-wide text-slate-500">Classe / matière</span><strong>{{ $note->enseignement?->classe?->nom }} · {{ $note->enseignement?->matiere?->nom }}</strong></p>
            <p><span class="block text-xs uppercase tracking-wide text-slate-500">Origine de la saisie</span><strong>{{ $note->source === 'ocr' ? 'Import OCR' : 'Saisie manuelle' }}</strong></p>
            <p><span class="block text-xs uppercase tracking-wide text-slate-500">Statut actuel</span><x-status-badge :value="$note->statut" /></p>
        </div>
        @if($note->source === 'ocr')
            <section class="mb-6 rounded-xl border border-indigo-100 bg-indigo-50 p-4">
                <h2 class="font-semibold text-indigo-950">Données de l’extraction OCR</h2>
                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs uppercase tracking-wide text-indigo-700">Identifiant détecté</dt><dd class="mt-1 font-medium text-slate-800">{{ $note->donnees_ocr['student_id'] ?? '—' }} · {{ $note->donnees_ocr['subject_id'] ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wide text-indigo-700">Statut OCR</dt><dd class="mt-1 text-slate-800">{{ $ocrCell['status'] ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wide text-indigo-700">Confiance</dt><dd class="mt-1 text-slate-800">{{ isset($ocrCell['confidence']) && is_numeric($ocrCell['confidence']) ? number_format((float) $ocrCell['confidence'] * 100, 1, ',', ' ').' %' : 'Non fournie' }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wide text-indigo-700">Marqueurs / indicateurs</dt><dd class="mt-1 break-words text-slate-800">{{ isset($ocrCell['flags']) ? json_encode($ocrCell['flags'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : 'Aucun' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs uppercase tracking-wide text-indigo-700">Candidats OCR</dt><dd class="mt-1 break-words text-slate-800">{{ isset($ocrCell['candidates']) ? json_encode($ocrCell['candidates'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : 'Aucun' }}</dd></div>
                </dl>
                @if($cropDataUri)
                    <div class="mt-4"><p class="mb-2 text-xs font-semibold uppercase tracking-wide text-indigo-700">Recadrage de la cellule</p><img src="{{ $cropDataUri }}" alt="Recadrage OCR de la note" class="max-h-48 rounded border border-indigo-200 bg-white p-1"></div>
                @endif
                @if($note->ocrImport)
                    <a class="mt-4 inline-block text-sm font-semibold text-indigo-800 underline" href="{{ route('scolarite.notes.importations.show', $note->ocrImport) }}">Consulter le lot d’import</a>
                @endif
            </section>
        @endif
        <form method="POST" action="{{ route('scolarite.notes.valider', $note) }}" class="space-y-5">
            @csrf @method('PATCH')
            <div><x-input-label for="libelle" value="Intitulé de l’évaluation" /><x-text-input id="libelle" name="libelle" class="mt-1.5 block w-full" :value="old('libelle', $note->libelle)" required /><x-input-error :messages="$errors->get('libelle')" class="mt-1.5" /></div>
            <div class="grid gap-5 sm:grid-cols-3">
                <div><x-input-label for="valeur" value="Note obtenue" /><x-text-input id="valeur" name="valeur" type="number" step="0.01" min="0" class="mt-1.5 block w-full" :value="old('valeur', $note->valeur)" required /><x-input-error :messages="$errors->get('valeur')" class="mt-1.5" /></div>
                <div><x-input-label for="bareme" value="Barème" /><x-text-input id="bareme" name="bareme" type="number" step="0.01" min="0.01" class="mt-1.5 block w-full" :value="old('bareme', $note->bareme)" required /><x-input-error :messages="$errors->get('bareme')" class="mt-1.5" /></div>
                <div><x-input-label for="date_evaluation" value="Date" /><x-text-input id="date_evaluation" name="date_evaluation" type="date" class="mt-1.5 block w-full" :value="old('date_evaluation', $note->date_evaluation->format('Y-m-d'))" required /><x-input-error :messages="$errors->get('date_evaluation')" class="mt-1.5" /></div>
            </div>
            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('scolarite.notes.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Retour</a><x-primary-button>Valider la note</x-primary-button></div>
        </form>
    </div>
@endsection
