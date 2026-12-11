@extends('layouts.app')
@section('title', 'Vérification des notes')
@section('content')
    @php($importErrors = $errors->hasAny(['fichier', 'enseignement_id', 'libelle', 'date_evaluation']))

    <x-page-heading title="Vérification des notes" description="Importez des relevés, vérifiez les extractions et validez les notes corrigées.">
        @if($enseignements->isNotEmpty())
            <button type="button" x-data x-on:click="$dispatch('open-modal', 'import-ocr')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30 active:scale-[0.98]">
                <x-icon name="scan" class="size-4" stroke="2.2" /> Importer un relevé (OCR)
            </button>
        @endif
    </x-page-heading>

    @if($enseignements->isEmpty())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-sm text-amber-800 shadow-card">
            <x-icon name="alert" class="mt-0.5 size-5 text-amber-600" />
            <span>Aucun enseignement n’est disponible pour rattacher un relevé : l’import OCR sera possible une fois une affectation créée.</span>
        </div>
    @else
        {{-- Import OCR : l'analyse d'un relevé peut durer plusieurs minutes, la modale le dit et se verrouille. --}}
        <x-modal name="import-ocr" :show="$importErrors" max-width="2xl">
            <form method="POST" action="{{ route('scolarite.notes.importer') }}" enctype="multipart/form-data"
                  x-data="{ busy: false, fichier: '' }" x-on:submit="busy = true" class="relative">
                @csrf

                <div class="flex items-start gap-3 border-b border-slate-100 px-6 py-4">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100"><x-icon name="scan" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-base font-semibold text-slate-900">Importer un relevé avec l’OCR</h2>
                        <p class="mt-0.5 text-[0.8rem] text-slate-500">Les notes extraites restent en attente jusqu’à leur validation. Les lignes non reconnues sont conservées dans le détail du lot.</p>
                    </div>
                    <button type="button" x-on:click="show = false" x-bind:disabled="busy" aria-label="Fermer"
                            class="-mr-2 grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 disabled:opacity-40">
                        <x-icon name="x" class="size-4" />
                    </button>
                </div>

                <div class="grid gap-5 px-6 py-5 md:grid-cols-2">
                    <div class="md:col-span-2" data-field>
                        <x-input-label for="fichier" value="Relevé de notes (PDF, JPG ou PNG)" />
                        <label for="fichier" @class([
                            'mt-1.5 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed px-6 py-7 text-center transition hover:border-indigo-300 hover:bg-indigo-50/40',
                            'border-rose-300 bg-rose-50/40' => $errors->has('fichier'),
                            'border-slate-200 bg-slate-50/60' => ! $errors->has('fichier'),
                        ]) x-bind:class="fichier && 'border-indigo-300! bg-indigo-50/50!'">
                            <span class="grid size-11 place-items-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-slate-200"><x-icon name="upload" class="size-5" /></span>
                            <span x-show="! fichier" class="text-sm text-slate-600"><span class="font-semibold text-indigo-600">Choisir un fichier</span> à analyser</span>
                            <span x-show="fichier" x-cloak class="max-w-full truncate text-sm font-semibold text-slate-800" x-text="fichier"></span>
                            <span class="text-xs text-slate-400">PDF, JPG ou PNG</span>
                        </label>
                        <input id="fichier" name="fichier" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="sr-only"
                               x-on:change="fichier = $event.target.files[0]?.name ?? ''">
                        <x-input-error :messages="$errors->get('fichier')" class="mt-1.5" />
                    </div>
                    <div class="md:col-span-2" data-field>
                        <x-input-label for="enseignement_id" value="Classe et enseignant du relevé" />
                        <select id="enseignement_id" name="enseignement_id" required class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">
                            <option value="">Choisir la classe et l’enseignant</option>
                            @foreach($releves as $releve)
                                <option value="{{ $releve['id'] }}" @selected(old('enseignement_id') == $releve['id'])>{{ $releve['label'] }} · {{ $releve['matieres'] }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-slate-500">Chaque colonne du relevé est rattachée à la matière dont le code est l’identifiant imprimé sur la fiche.</p>
                        <x-input-error :messages="$errors->get('enseignement_id')" class="mt-1.5" />
                    </div>
                    <div data-field>
                        <x-input-label for="libelle" value="Intitulé de l’évaluation" />
                        <x-text-input id="libelle" name="libelle" class="mt-1.5 block w-full" :value="old('libelle')" required maxlength="120" placeholder="Ex. Contrôle n° 2" />
                        <x-input-error :messages="$errors->get('libelle')" class="mt-1.5" />
                    </div>
                    <div data-field>
                        <x-input-label for="date_evaluation" value="Date de l’évaluation" />
                        <x-text-input id="date_evaluation" name="date_evaluation" type="date" class="mt-1.5 block w-full" :value="old('date_evaluation')" required />
                        <x-input-error :messages="$errors->get('date_evaluation')" class="mt-1.5" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                    <button type="button" x-on:click="show = false" x-bind:disabled="busy"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 disabled:opacity-50">Annuler</button>
                    <button type="submit" x-bind:disabled="busy"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 disabled:opacity-70">
                        <x-icon name="scan" class="size-4" stroke="2.2" x-show="! busy" />
                        <svg x-show="busy" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="busy ? 'Analyse en cours…' : 'Analyser le relevé'">Analyser le relevé</span>
                    </button>
                </div>

                {{-- Pendant l'analyse : le service OCR peut répondre en plusieurs minutes. --}}
                <div x-show="busy" x-cloak x-transition.opacity class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 rounded-2xl bg-white/90 px-8 text-center backdrop-blur-sm" role="status" aria-live="polite">
                    <span class="relative grid size-14 place-items-center">
                        <span class="absolute inset-0 animate-ping rounded-2xl bg-indigo-400/25"></span>
                        <span class="relative grid size-14 place-items-center rounded-2xl bg-brand-gradient text-white shadow-lg shadow-indigo-600/30"><x-icon name="scan" class="size-6" /></span>
                    </span>
                    <p class="text-base font-semibold text-slate-900">Analyse du relevé en cours…</p>
                    <p class="max-w-sm text-[0.82rem] text-slate-500">L’extraction peut prendre quelques minutes. Gardez cette page ouverte : vous serez redirigé vers le lot dès qu’il est prêt.</p>
                </div>
            </form>
        </x-modal>
    @endif

    <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold text-slate-900">Lots d’import OCR</h2></div>
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-[0.7rem] font-semibold uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Évaluation</th><th class="px-5 py-3">Classe / enseignant</th><th class="px-5 py-3">Créé le</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-slate-100 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50/70">
                @forelse($imports as $import)
                    <tr>
                        <td class="px-5 py-3.5 font-medium text-slate-900">{{ $import->libelle }}<span class="block text-xs text-slate-400">{{ $import->date_evaluation->format('d/m/Y') }}</span></td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $import->enseignement?->classe?->nom }} · {{ $import->enseignement?->maitre?->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $import->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :value="$import->statut" /></td>
                        <td class="whitespace-nowrap px-5 py-3 text-right space-x-1.5"><x-icon-button :href="route('scolarite.notes.importations.show', $import)" icon="eye" label="Consulter" tone="slate" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state message="Aucun lot OCR n’a encore été traité." :filterable="false" /></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <x-pagination :paginator="$imports" />
    </section>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
        <div class="border-b border-slate-100 px-5 py-3.5"><h2 class="font-semibold text-slate-900">Notes transmises</h2></div>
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
