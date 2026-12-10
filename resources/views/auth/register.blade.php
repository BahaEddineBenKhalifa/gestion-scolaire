<x-guest-layout>
    <div class="mb-7">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-violet-50 text-violet-600 ring-1 ring-violet-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Créer un compte parent</h1>
        <p class="mt-1.5 text-sm text-slate-500">Un compte parent vous permet de suivre la scolarité de vos enfants.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5"
          x-data="{
              loading: false,
              pwd: '',
              get score() {
                  let s = 0;
                  if (this.pwd.length >= 8) s++;
                  if (this.pwd.length >= 12) s++;
                  if (/[A-Z]/.test(this.pwd) && /[a-z]/.test(this.pwd)) s++;
                  if (/\d/.test(this.pwd) && /[^A-Za-z0-9]/.test(this.pwd)) s++;
                  return s;
              },
              get label() { return ['Trop court', 'Faible', 'Correct', 'Bon', 'Excellent'][this.score]; },
          }"
          x-on:submit="loading = true">
        @csrf

        <div class="space-y-1.5">
            <x-input-label for="name" value="Nom complet" />
            <x-icon-input icon="user" id="name" type="text" name="name" :value="old('name')" placeholder="Prénom Nom" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="email" value="Adresse courriel" />
            <x-icon-input icon="mail" id="email" type="email" name="email" :value="old('email')" placeholder="nom@exemple.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password" value="Mot de passe" />
            <x-icon-input icon="lock" :password="true" id="password" type="password" name="password" placeholder="8 caractères minimum" required autocomplete="new-password" x-model="pwd" />
            <div class="flex items-center gap-3 pt-1" x-show="pwd.length" x-cloak>
                <div class="grid flex-1 grid-cols-4 gap-1.5" aria-hidden="true">
                    <template x-for="i in 4" :key="i">
                        <span class="h-1.5 rounded-full transition-colors duration-300"
                              :class="i <= score ? ['bg-rose-500', 'bg-amber-500', 'bg-lime-500', 'bg-emerald-500'][score - 1] : 'bg-slate-200'"></span>
                    </template>
                </div>
                <span class="w-16 text-right text-[0.72rem] font-semibold text-slate-500" x-text="label"></span>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="space-y-1.5">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-icon-input icon="lock" :password="true" id="password_confirmation" type="password" name="password_confirmation" placeholder="Saisissez-le à nouveau" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full justify-center py-3" x-bind:disabled="loading">
            <svg x-show="loading" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            Créer mon compte
        </x-primary-button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Déjà inscrit ?
        <a class="font-semibold text-indigo-600 transition hover:text-indigo-800" href="{{ route('login') }}">Se connecter</a>
    </p>
</x-guest-layout>
