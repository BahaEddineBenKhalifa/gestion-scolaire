@extends('layouts.app')
@section('title', 'Vérification des notes')
@section('content')
    <x-page-heading title="Vérification des notes" description="Importez des relevés, vérifiez les extractions et validez les notes corrigées." />
    <section class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card">
        <h2 class="text-lg font-semibold text-slate-900">Importer un relevé avec l’OCR</h2>
        <p class="mt-1 text-sm text-slate-600">Les notes extraites restent en attente jusqu’à leur validation explicite par la scolarité. Les lignes non reconnues sont conservées dans le détail du lot.</p>
        @if($enseignements->isEmpty())
            <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">Aucun enseignement n’est disponible pour rattacher un relevé.</p>
        @else
            <form method="POST" action="{{ route('scolarite.notes.importer') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                <div class="md:col-span-2">
                    <x-input-label for="fichier" value="Relevé de notes (PDF, JPG ou PNG)" />
                    <input id="fichier" name="fichier" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="mt-1 block w-full rounded-lg border border-slate-300 text-sm text-slate-700 file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-slate-700">
                    <x-input-error :messages="$errors->get('fichier')" class="mt-1.5" />
                </div>
                <div>
                    <x-input-label for="enseignement_id" value="Classe et matière" />
                    <select id="enseignement_id" name="enseignement_id" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Choisir un enseignement</option>
                        @foreach($enseignements as $enseignement)
                            <option value="{{ $enseignement->id }}" @selected(old('enseignement_id') == $enseignement->id)>{{ $enseignement->classe->nom }} · {{ $enseignement->matiere->nom }} — {{ $enseignement->maitre->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('enseignement_id')" class="mt-1.5" />
                </div>
                <div>
                    <x-input-label for="libelle" value="Intitulé de l’évaluation" />
                    <x-text-input id="libelle" name="libelle" class="mt-1.5 block w-full" :value="old('libelle')" required maxlength="120" />
                    <x-input-error :messages="$errors->get('libelle')" class="mt-1.5" />
                </div>
                <div>
                    <x-input-label for="date_evaluation" value="Date de l’évaluation" />
                    <x-text-input id="date_evaluation" name="date_evaluation" type="date" class="mt-1.5 block w-full" :value="old('date_evaluation')" required />
                    <x-input-error :messages="$errors->get('date_evaluation')" class="mt-1.5" />
                </div>
                <div class="flex items-end justify-end">
                    <x-primary-button>Analyser le relevé</x-primary-button>
                </div>
            </form>
        @endif
    </section>

    <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold text-slate-900">Lots d’import OCR</h2></div>
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Évaluation</th><th class="px-5 py-3">Classe / matière</th><th class="px-5 py-3">Créé le</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($imports as $import)
                    <tr>
                        <td class="px-5 py-3.5 font-medium text-slate-900">{{ $import->libelle }}<span class="block text-xs text-slate-400">{{ $import->date_evaluation->format('d/m/Y') }}</span></td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $import->enseignement?->classe?->nom }} · {{ $import->enseignement?->matiere?->nom }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $import->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :value="$import->statut" /></td>
                        <td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('scolarite.notes.importations.show', $import)" icon="eye" label="Consulter" tone="slate" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucun lot OCR n’a encore été traité." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$imports" />
    </section>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <x-grid.toolbar placeholder="Élève, matricule ou évaluation…" :filters="$filtres ?? []" :total="$notes->total()" />
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><x-grid.th sort="eleve">Élève</x-grid.th><x-grid.th sort="evaluation">Évaluation</x-grid.th><th class="px-5 py-3">Classe / matière</th><x-grid.th sort="note">Note</x-grid.th><x-grid.th sort="statut">Statut</x-grid.th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($notes as $note)
                    <tr><td class="px-5 py-3.5 font-medium text-slate-900">{{ $note->eleve?->prenom }} {{ $note->eleve?->nom }}</td><td class="px-5 py-3.5 text-slate-600">{{ $note->libelle }}<span class="block text-xs text-slate-400">{{ $note->date_evaluation->format('d/m/Y') }}</span></td><td class="px-5 py-3.5 text-slate-600">{{ $note->enseignement?->classe?->nom }} · {{ $note->enseignement?->matiere?->nom }}</td><td class="px-5 py-3.5 font-semibold">{{ $note->valeur }} / {{ $note->bareme }}@if($note->source === 'ocr')<span class="block text-xs font-normal text-indigo-600">OCR</span>@endif</td><td class="px-5 py-3.5"><x-status-badge :value="$note->statut" /></td><td class="px-5 py-3.5 text-right">@if($note->statut === \App\Models\Note::STATUT_EN_ATTENTE)<x-icon-button :href="route('scolarite.notes.verification', $note)" icon="clipboard-check" label="Vérifier" tone="slate" />@else<span class="text-slate-400">—</span>@endif</td></tr>
                @empty
                    <tr><td colspan="6"><x-empty-state message="Aucune note n’a encore été transmise." /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$notes" />
    </div>
@endsection
