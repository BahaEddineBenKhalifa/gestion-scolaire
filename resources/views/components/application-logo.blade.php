{{--
    Logo de l'application : un écusson d'école (confiance, établissement) portant une toque de
    diplômé (réussite) au-dessus d'un livre ouvert (apprentissage).
    Les identifiants de dégradé sont propres à chaque instance : plusieurs logos sur une même page
    ne se volent pas leurs couleurs.
--}}
@php($uid = 'logo-'.\Illuminate\Support\Str::random(6))
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ config('app.name', 'École privée') }}" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $uid }}-bg" x1="8" y1="3" x2="42" y2="45" gradientUnits="userSpaceOnUse">
            <stop stop-color="#6366F1" />
            <stop offset="1" stop-color="#7C3AED" />
        </linearGradient>
        <linearGradient id="{{ $uid }}-shine" x1="24" y1="3" x2="24" y2="26" gradientUnits="userSpaceOnUse">
            <stop stop-color="#FFFFFF" stop-opacity="0.22" />
            <stop offset="1" stop-color="#FFFFFF" stop-opacity="0" />
        </linearGradient>
    </defs>

    {{-- Écusson --}}
    <path d="M24 2.5 41.5 8.6V22.4C41.5 33.3 34 41.6 24 45.5 14 41.6 6.5 33.3 6.5 22.4V8.6L24 2.5Z" fill="url(#{{ $uid }}-bg)" />
    <path d="M24 2.5 41.5 8.6V22.4C41.5 23.6 41.4 24.8 41.2 26H6.8C6.6 24.8 6.5 23.6 6.5 22.4V8.6L24 2.5Z" fill="url(#{{ $uid }}-shine)" />

    {{-- Toque --}}
    <path d="M24 9.6 35.2 14.4 24 19.2 12.8 14.4 24 9.6Z" fill="#FFFFFF" />
    <path d="M17.6 16.6V20.2C17.6 21.9 20.5 23.2 24 23.2S30.4 21.9 30.4 20.2V16.6L24 19.4 17.6 16.6Z" fill="#FFFFFF" fill-opacity="0.85" />
    <path d="M33.6 15.2V20.4" stroke="#FCD34D" stroke-width="1.3" stroke-linecap="round" />
    <circle cx="33.6" cy="21.3" r="1.3" fill="#FCD34D" />

    {{-- Livre ouvert --}}
    <path d="M23.2 27.6C20.2 25.9 16.6 25.6 13.4 26.6V35.4C16.6 34.5 20.2 34.8 23.2 36.4V27.6Z" fill="#FFFFFF" />
    <path d="M24.8 27.6C27.8 25.9 31.4 25.6 34.6 26.6V35.4C31.4 34.5 27.8 34.8 24.8 36.4V27.6Z" fill="#FFFFFF" fill-opacity="0.85" />
</svg>
