<x-guest-layout>
    <div class="mb-6">
        <span class="mb-4 grid size-12 place-items-center rounded-2xl bg-sky-50 text-sky-600 ring-1 ring-sky-100">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 13V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h8"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7M16 19l2 2 4-4"/></svg>
        </span>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950">Vérification de l’adresse courriel</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">Merci pour votre inscription. Avant de commencer, vérifiez votre adresse courriel en suivant le lien qui vous a été envoyé. Si vous ne l’avez pas reçu, vous pouvez demander un nouvel envoi.</p>
    </div>

    @if(session('status') === 'verification-link-sent')
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm font-medium text-emerald-800">Un nouveau lien de vérification vient d’être envoyé.</div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<x-primary-button class="w-full justify-center py-3">Renvoyer le courriel</x-primary-button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800">Déconnexion</button></form>
    </div>
</x-guest-layout>
