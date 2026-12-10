{{--
    Notifications « toast », sur le modèle de DentaFlow : en haut à droite, sous la barre d'en-tête,
    pour ne rien recouvrir d'utile. Chaque message part seul après quelques secondes (le compte à
    rebours s'arrête pendant le survol) ; au-delà d'un message, un bouton les ferme tous.

    Les messages de session sont lus ici ; un script peut en ajouter avec
    window.dispatchEvent(new CustomEvent('toast', { detail: { tone: 'success', text: '…' } })).
--}}
@php
    // Certains écrans (profil, vérification) posent une clé technique dans `status` : on l'affiche en clair.
    $statusMessages = [
        'profile-updated' => 'Profil enregistré.',
        'password-updated' => 'Mot de passe mis à jour.',
        'verification-link-sent' => 'Un nouveau lien de vérification a été envoyé.',
    ];

    $toasts = [];
    if ($status = session('status')) {
        $toasts[] = ['tone' => 'success', 'text' => $statusMessages[$status] ?? $status];
    }
    if ($error = session('error')) {
        $toasts[] = ['tone' => 'error', 'text' => $error];
    }
    if ($errors->any() && ! ($hideErrors ?? false)) {
        $count = count($errors->all());
        $toasts[] = [
            'tone' => 'error',
            'title' => 'Veuillez corriger les champs signalés.',
            'text' => $count === 1 ? $errors->first() : $errors->first().' (+'.($count - 1).' autre'.($count > 2 ? 's' : '').')',
        ];
    }
@endphp

<div x-data="toaster(@js($toasts))"
     class="pointer-events-none fixed right-3 top-[4.75rem] z-[100] flex w-[calc(100%-1.5rem)] max-w-sm flex-col items-end gap-2 sm:right-5"
     role="status" aria-live="assertive">
    <button type="button" x-show="items.length > 1" x-cloak x-on:click="dismissAll()"
            class="pointer-events-auto rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[0.7rem] font-medium text-slate-500 shadow-card transition hover:text-slate-900">
        Tout fermer
    </button>

    <template x-for="toast in items" x-bind:key="toast.id">
        <div x-show="toast.visible"
             x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-6 opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="translate-x-6 opacity-0"
             x-on:mouseenter="pause(toast)" x-on:mouseleave="resume(toast)"
             class="pointer-events-auto relative w-full overflow-hidden rounded-xl border bg-white shadow-pop"
             x-bind:class="tones[toast.tone].border">
            {{-- La teinte est posée par-dessus un fond opaque : le contenu de la page ne transparaît pas. --}}
            <span class="pointer-events-none absolute inset-0" x-bind:class="tones[toast.tone].tint"></span>

            <div class="relative flex items-start gap-3 p-3.5">
                <span class="grid size-8 shrink-0 place-items-center rounded-lg" x-bind:class="tones[toast.tone].chip">
                    <svg x-show="toast.tone === 'success'" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    <svg x-show="toast.tone === 'error' || toast.tone === 'warning'" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3M12 9v4M12 17h.01"/></svg>
                    <svg x-show="toast.tone === 'info'" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                </span>

                <div class="min-w-0 flex-1 pt-0.5">
                    <p x-show="toast.title" x-text="toast.title" class="text-[0.82rem] font-semibold leading-snug text-slate-900"></p>
                    <p x-text="toast.text" class="text-[0.82rem] font-medium leading-snug" x-bind:class="toast.title ? 'mt-0.5 text-slate-600' : 'text-slate-800'"></p>
                </div>

                <button type="button" x-on:click="dismiss(toast)" aria-label="Fermer la notification"
                        class="-mr-1 -mt-1 grid size-7 shrink-0 place-items-center rounded-md text-slate-400 transition hover:bg-white hover:text-slate-700">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Le temps restant, qui se fige au survol. --}}
            <span class="absolute inset-x-0 bottom-0 h-0.5 origin-left" x-bind:class="tones[toast.tone].bar"
                  x-bind:style="`animation: toast-countdown ${toast.duration}ms linear forwards; animation-play-state: ${toast.paused ? 'paused' : 'running'}`"></span>
        </div>
    </template>

    <noscript>
        @foreach($toasts as $toast)
            <div class="pointer-events-auto w-full rounded-xl border border-slate-200 bg-white p-3.5 text-sm text-slate-800 shadow-pop">{{ $toast['text'] }}</div>
        @endforeach
    </noscript>
</div>
