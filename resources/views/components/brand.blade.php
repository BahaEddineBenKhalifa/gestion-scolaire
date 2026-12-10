{{-- Logo + nom de l'établissement. `tone` : dark (texte foncé, fond clair) ou light (fond sombre). --}}
@props(['tone' => 'dark', 'subtitle' => 'Gestion scolaire'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <x-application-logo class="size-10 shrink-0 drop-shadow-sm" />
    <span class="leading-tight">
        <span @class(['block text-[1.05rem] font-bold tracking-tight', 'text-slate-900' => $tone === 'dark', 'text-white' => $tone === 'light'])>École <span @class(['text-indigo-600' => $tone === 'dark', 'text-indigo-300' => $tone === 'light'])>privée</span></span>
        @if($subtitle)
            <span @class(['block text-xs font-medium', 'text-slate-500' => $tone === 'dark', 'text-indigo-200/80' => $tone === 'light'])>{{ $subtitle }}</span>
        @endif
    </span>
</span>
