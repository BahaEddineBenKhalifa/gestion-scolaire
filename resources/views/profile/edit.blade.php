<x-app-layout>
    @php
        $roleLabels = [
            \App\Models\User::ROLE_ADMIN => 'Administrateur',
            \App\Models\User::ROLE_SCOLARITE => 'Scolarité',
            \App\Models\User::ROLE_MAITRE => 'Maître',
            \App\Models\User::ROLE_PARENT => 'Parent',
        ];
        $roleLabel = $roleLabels[$user->role] ?? ucfirst(str_replace('_', ' ', (string) $user->role));
        $isActive = $user->is_active ?? true;
        $icons = [
            'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
            'student' => 'M22 10 12 5 2 10l10 5 10-5ZM6 12v5c3 3 9 3 12 0v-5',
            'school' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6',
            'check' => 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11',
            'wallet' => 'M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4',
            'message' => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z',
            'book' => 'M4 19.5V5a2 2 0 0 1 2-2h14v16H6.5a2.5 2.5 0 0 0 0 5H20',
            'calendar' => 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z',
        ];
        $tiles = ['bg-indigo-50 text-indigo-600', 'bg-emerald-50 text-emerald-600', 'bg-amber-50 text-amber-600'];
    @endphp

    {{-- Carte d'identité --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card">
        <div class="relative h-32 bg-navy-900 sm:h-40">
            <div class="bg-grid-faint absolute inset-0 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
            <div class="absolute -left-10 -top-16 size-64 rounded-full bg-indigo-500/40 blur-3xl"></div>
            <div class="absolute -bottom-20 right-10 size-72 rounded-full bg-violet-500/40 blur-3xl"></div>
            <x-application-logo class="absolute right-6 top-6 size-10 opacity-90" />
        </div>

        <div class="flex flex-col gap-5 px-6 pb-6 sm:flex-row sm:items-end sm:justify-between sm:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="relative -mt-12 w-fit sm:-mt-10">
                    <x-avatar :user="$user" size="xl" class="ring-4 ring-white shadow-pop" />
                    <span @class(['absolute bottom-2 right-1 size-4 rounded-full ring-[3px] ring-white', 'bg-emerald-500' => $isActive, 'bg-slate-400' => ! $isActive])
                          title="{{ $isActive ? 'Compte actif' : 'Compte inactif' }}"></span>
                </div>
                <div class="pb-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-950">{{ $user->name }}</h1>
                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/15">{{ $roleLabel }}</span>
                    </div>
                    <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="m22 6-10 7L2 6"/></svg>
                            {{ $user->email }}
                        </span>
                        @if($user->created_at)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons['calendar'] }}"/></svg>
                                Membre depuis {{ $user->created_at->translatedFormat('F Y') }}
                            </span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 sm:pb-1">
                @if($user->email_verified_at)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        Courriel vérifié
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">Courriel non vérifié</span>
                @endif
                <span @class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset', 'bg-emerald-50 text-emerald-700 ring-emerald-600/15' => $isActive, 'bg-slate-100 text-slate-600 ring-slate-500/15' => ! $isActive])>
                    <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => $isActive, 'bg-slate-400' => ! $isActive])></span>
                    {{ $isActive ? 'Compte actif' : 'Compte inactif' }}
                </span>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Colonne de gauche : activité et détails --}}
        <div class="space-y-6">
            @if(count($stats))
                <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card">
                    <h2 class="text-sm font-semibold text-slate-900">Activité</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Vos repères dans l’établissement.</p>
                    <ul class="mt-5 space-y-3">
                        @foreach($stats as $i => $stat)
                            <li class="flex items-center gap-3.5 rounded-2xl border border-slate-100 p-3 transition hover:border-slate-200 hover:bg-slate-50/60">
                                <span class="{{ $tiles[$i % count($tiles)] }} grid size-10 shrink-0 place-items-center rounded-xl">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$stat['icon']] ?? $icons['check'] }}"/></svg>
                                </span>
                                <span class="min-w-0 flex-1 truncate text-sm font-medium text-slate-600">{{ $stat['label'] }}</span>
                                <span class="text-xl font-bold tabular-nums text-slate-900">{{ number_format($stat['value'], 0, ',', ' ') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card">
                <h2 class="text-sm font-semibold text-slate-900">Détails du compte</h2>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Rôle</dt>
                        <dd class="font-medium text-slate-900">{{ $roleLabel }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Identifiant</dt>
                        <dd class="font-mono text-xs font-medium text-slate-700">#{{ str_pad((string) $user->id, 5, '0', STR_PAD_LEFT) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Créé le</dt>
                        <dd class="font-medium text-slate-900">{{ $user->created_at?->translatedFormat('d F Y') ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-slate-500">Dernière mise à jour</dt>
                        <dd class="font-medium text-slate-900">{{ $user->updated_at?->diffForHumans() ?? '—' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Colonne de droite : formulaires --}}
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                @include('profile.partials.update-password-form')
            </section>

            <section class="rounded-3xl border border-rose-200/70 bg-white p-6 shadow-card sm:p-8">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
