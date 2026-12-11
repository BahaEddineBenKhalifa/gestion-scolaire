@extends('layouts.app')
@section('title', 'Réclamation')
@section('content')
    @php($auteur = $reclamation->auteur)
    @php($roles = [\App\Models\User::ROLE_PARENT => 'Parent', \App\Models\User::ROLE_MAITRE => 'Maître'])
    <x-page-heading :title="$reclamation->sujet" :description="'Reçue le '.$reclamation->created_at->format('d/m/Y à H:i')" />
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
        <form data-modal-form data-modal-size="xl" method="POST" action="{{ route('scolarite.reclamations.traiter', $reclamation) }}" class="space-y-6">
            @csrf @method('PATCH')

            {{-- Qui écrit, à propos de qui --}}
            <div class="flex flex-wrap items-center gap-3">
                @if($auteur)<x-avatar :user="$auteur" />@endif
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-900">{{ $auteur?->name ?? 'Auteur inconnu' }}</p>
                    <p class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 font-semibold text-slate-600">{{ $roles[$reclamation->type] ?? ucfirst($reclamation->type) }}</span>
                        @if($reclamation->eleve)
                            <span class="rounded-full bg-indigo-50 px-2 py-0.5 font-semibold text-indigo-700">Élève : {{ $reclamation->eleve->prenom }} {{ $reclamation->eleve->nom }}</span>
                        @endif
                        <span>{{ $reclamation->created_at->diffForHumans() }}</span>
                    </p>
                </div>
                <x-status-badge :value="$reclamation->statut" />
            </div>

            {{-- Le fil : la demande, puis la réponse déjà envoyée --}}
            <div class="space-y-3">
                <div class="max-w-[90%] rounded-2xl rounded-tl-md bg-slate-100 px-4 py-3">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-slate-400">{{ $reclamation->sujet }}</p>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-800">{{ $reclamation->message }}</p>
                </div>
                @if($reclamation->reponse)
                    <div class="ml-auto max-w-[90%] rounded-2xl rounded-tr-md bg-indigo-600 px-4 py-3 text-white">
                        <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-indigo-200">Réponse de {{ $reclamation->traiteePar?->name ?? 'la scolarité' }}{{ $reclamation->traitee_le ? ' · '.$reclamation->traitee_le->format('d/m/Y H:i') : '' }}</p>
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-6">{{ $reclamation->reponse }}</p>
                    </div>
                @endif
            </div>

            {{-- Traitement --}}
            <div class="space-y-4 rounded-2xl border border-slate-200 p-4">
                <fieldset>
                    <legend class="text-sm font-semibold text-slate-800">Statut</legend>
                    <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach([
                            'ouverte' => ['Ouverte', 'peer-checked:border-slate-400 peer-checked:bg-slate-100 peer-checked:text-slate-900'],
                            'en_cours' => ['En cours', 'peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-checked:text-amber-800'],
                            'resolue' => ['Résolue', 'peer-checked:border-emerald-400 peer-checked:bg-emerald-50 peer-checked:text-emerald-800'],
                            'rejetee' => ['Rejetée', 'peer-checked:border-rose-400 peer-checked:bg-rose-50 peer-checked:text-rose-800'],
                        ] as $valeur => [$libelle, $actif])
                            <label class="cursor-pointer">
                                <input type="radio" name="statut" value="{{ $valeur }}" class="peer sr-only" @checked(old('statut', $reclamation->statut) === $valeur) required>
                                <span class="flex h-10 items-center justify-center rounded-xl border border-slate-200 text-sm font-semibold text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 peer-focus-visible:ring-4 peer-focus-visible:ring-indigo-500/20 {{ $actif }}">{{ $libelle }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('statut')" class="mt-1.5" />
                </fieldset>
                <div>
                    <x-input-label for="reponse" :value="$reclamation->reponse ? 'Modifier la réponse' : 'Réponse à '.($auteur?->name ?? 'l’auteur')" />
                    <textarea id="reponse" name="reponse" rows="4" placeholder="Votre réponse sera visible par l’auteur de la réclamation." class="mt-1.5 block w-full rounded-xl border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15">{{ old('reponse', $reclamation->reponse) }}</textarea>
                    <x-input-error :messages="$errors->get('reponse')" class="mt-1.5" />
                    <p class="mt-1 text-xs text-slate-500">Obligatoire pour « Résolue » ou « Rejetée ».</p>
                </div>
            </div>

            <div class="form-actions flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('scolarite.reclamations.index') }}" data-modal-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Fermer</a>
                <x-primary-button>Enregistrer le traitement</x-primary-button>
            </div>
        </form>
    </div>
@endsection
