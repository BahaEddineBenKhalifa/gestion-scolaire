{{-- ========== Modale « distante » : formulaires d'ajout et de modification ========== --}}
<div x-data="remoteModal(@js($modalRestore))" x-on:keydown.escape.window="close()">
    <div x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-start justify-center overflow-y-auto p-4 sm:items-center sm:p-6"
         role="dialog" aria-modal="true" x-bind:aria-label="title">
        <div x-show="open" x-transition.opacity.duration.200ms class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" x-on:click="close()"></div>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-3 sm:scale-[0.97]" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 sm:scale-[0.97]"
             class="relative flex max-h-[calc(100vh-2rem)] w-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-pop sm:max-h-[calc(100vh-3rem)]"
             x-bind:class="sizeClass">
            <header class="flex shrink-0 items-start gap-3.5 border-b border-slate-100 px-6 py-4">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                    <template x-if="/\/(create|appel)(\?|$)/.test(url ?? '')"><x-icon name="plus" class="size-5" /></template>
                    <template x-if="! /\/(create|appel)(\?|$)/.test(url ?? '')"><x-icon name="edit" class="size-5" /></template>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <h2 class="truncate text-[1.05rem] font-bold leading-tight text-slate-900" x-text="title || 'Chargement…'"></h2>
                    <p class="mt-0.5 text-[0.8rem] text-slate-500" x-show="subtitle" x-text="subtitle"></p>
                </div>
                <button type="button" x-on:click="close()" class="-mr-1.5 grid size-9 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Fermer">
                    <x-icon name="x" class="size-5" />
                </button>
            </header>

            <div class="min-h-0 flex-1 overflow-y-auto px-6 py-6" data-remote-body x-on:click="onBodyClick($event)">
                <div data-error-summary class="mb-5 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Veuillez corriger les points suivants.</p>
                    <ul x-ref="summary" class="mt-1 list-disc space-y-0.5 pl-5"></ul>
                </div>

                <div x-show="loading" class="space-y-5" aria-live="polite" aria-busy="true">
                    @foreach([1, 2, 3] as $row)
                        <div class="space-y-2"><div class="h-3 w-28 animate-pulse rounded bg-slate-200"></div><div class="h-11 animate-pulse rounded-xl bg-slate-100"></div></div>
                    @endforeach
                    <span class="sr-only">Chargement du formulaire…</span>
                </div>

                <div x-show="failed" x-cloak class="flex flex-col items-center py-6 text-center">
                    <span class="grid size-12 place-items-center rounded-2xl bg-rose-50 text-rose-600"><x-icon name="alert" class="size-6" /></span>
                    <p class="mt-4 font-semibold text-slate-900">Impossible d’ouvrir ce formulaire ici.</p>
                    <p class="mt-1 text-sm text-slate-500">Vous pouvez l’ouvrir dans une page dédiée.</p>
                    <a x-bind:href="url" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Ouvrir la page <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>

                <div x-ref="body"></div>
            </div>
        </div>
    </div>
</div>

{{-- ========== Confirmation (suppression) ========== --}}
<div x-data="confirmDialog" x-on:keydown.escape.window="cancel()">
    <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="alertdialog" aria-modal="true" x-bind:aria-label="title">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" x-on:click="cancel()"></div>
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-pop">
            <div class="flex items-start gap-4">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-100"><x-icon name="alert" class="size-5" /></span>
                <div class="pt-0.5">
                    <h2 class="text-base font-bold text-slate-900" x-text="title"></h2>
                    <p class="mt-1 text-sm text-slate-600" x-text="message"></p>
                    <p class="mt-1 text-xs text-slate-400">Cette action est définitive.</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-ref="cancel" x-on:click="cancel()">Annuler</x-secondary-button>
                <x-danger-button type="button" x-on:click="accept()"><x-icon name="trash" class="size-4" /><span x-text="label"></span></x-danger-button>
            </div>
        </div>
    </div>
</div>

{{-- ========== Palette de recherche (Ctrl + K) ========== --}}
<div x-data="commandPalette(@js($paletteItems), @js($paletteSearches))" x-on:keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-start justify-center p-4 pt-[12vh]" role="dialog" aria-modal="true" aria-label="Recherche">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" x-on:click="open = false"></div>
        <div x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             class="relative w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-pop">
            <div class="flex items-center gap-3 border-b border-slate-100 px-4">
                <x-icon name="search" class="size-5 text-slate-400" />
                <input x-ref="input" x-model="query" x-on:input="active = 0" type="text"
                       x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)" x-on:keydown.enter.prevent="go()"
                       placeholder="{{ $paletteSearches ? 'Nom d’élève, d’utilisateur ou page…' : 'Aller à une page…' }}"
                       class="h-14 flex-1 border-0 bg-transparent px-0 text-[0.95rem] text-slate-900 placeholder:text-slate-400 focus:ring-0">
                <kbd class="rounded-md border border-slate-200 px-1.5 py-0.5 text-[0.65rem] font-semibold text-slate-400">Échap</kbd>
            </div>
            <ul x-ref="list" class="max-h-80 overflow-y-auto p-2">
                <template x-for="(result, index) in results" :key="result.href + result.label">
                    <li>
                        <a x-bind:href="result.href" x-bind:data-active="index === active" x-on:mouseenter="active = index"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition"
                           x-bind:class="index === active ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700'">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg" x-bind:class="result.kind === 'search' ? 'bg-indigo-100 text-indigo-600' : 'bg-slate-100 text-slate-500'">
                                <x-icon name="search" class="size-4" x-show="result.kind === 'search'" />
                                <x-icon name="arrow-right" class="size-4" x-show="result.kind !== 'search'" />
                            </span>
                            <span class="min-w-0 flex-1 truncate font-medium" x-text="result.label"></span>
                            <span class="shrink-0 text-xs text-slate-400" x-text="result.group"></span>
                        </a>
                    </li>
                </template>
                <li x-show="! results.length" class="px-3 py-8 text-center text-sm text-slate-500">Aucun résultat.</li>
            </ul>
            <div class="flex items-center gap-4 border-t border-slate-100 bg-slate-50/70 px-4 py-2.5 text-[0.7rem] text-slate-400">
                <span><kbd class="font-sans font-semibold text-slate-500">↑ ↓</kbd> naviguer</span>
                <span><kbd class="font-sans font-semibold text-slate-500">Entrée</kbd> ouvrir</span>
                <span class="ml-auto"><kbd class="font-sans font-semibold text-slate-500">Ctrl K</kbd> ouvrir/fermer</span>
            </div>
        </div>
    </div>
</div>
