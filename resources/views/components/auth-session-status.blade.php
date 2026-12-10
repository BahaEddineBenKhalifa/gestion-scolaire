@props(['status'])

@if ($status)
    @php($message = [
        'passwords.sent' => 'Un lien de réinitialisation a été envoyé à votre adresse courriel.',
        'passwords.reset' => 'Votre mot de passe a été réinitialisé.',
        'verification-link-sent' => 'Un nouveau lien de vérification a été envoyé.',
        'profile-updated' => 'Profil enregistré.',
        'password-updated' => 'Mot de passe mis à jour.',
    ][$status] ?? $status)
    <div role="status" {{ $attributes->merge(['class' => 'rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm font-medium text-emerald-800']) }}>
        {{ $message }}
    </div>
@endif
