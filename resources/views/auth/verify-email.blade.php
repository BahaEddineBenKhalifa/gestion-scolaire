<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-950">Vérification de l’adresse courriel</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Merci pour votre inscription. Avant de commencer, vérifiez votre adresse courriel en suivant le lien qui vous a été envoyé. Si vous ne l’avez pas reçu, vous pouvez demander un nouvel envoi.</p>
    </div>
    @if(session('status') === 'verification-link-sent')
        <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">Un nouveau lien de vérification vient d’être envoyé.</div>
    @endif
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<x-primary-button>Renvoyer le courriel</x-primary-button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Déconnexion</button></form>
    </div>
</x-guest-layout>
