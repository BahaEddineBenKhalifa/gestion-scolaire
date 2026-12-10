{{--
    En-tête de page. L'action (création) s'ouvre dans une modale par défaut : `action-modal="false"`
    pour un lien classique. `action-size` : sm, md, lg, xl, 2xl, 3xl, 4xl. Le slot accueille d'autres boutons.
--}}
@props(['title', 'description' => null, 'actionUrl' => null, 'actionLabel' => null, 'actionModal' => true, 'actionSize' => null, 'icon' => 'plus'])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        <h1 data-page-title class="text-2xl font-bold tracking-tight text-slate-950 sm:text-[1.6rem]">{{ $title }}</h1>
        @if($description)
            <p data-page-description class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>
    @if(($actionUrl && $actionLabel) || $slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $slot }}
            @if($actionUrl && $actionLabel)
                <a href="{{ $actionUrl }}" @if($actionModal) data-modal @if($actionSize) data-modal-size="{{ $actionSize }}" @endif @endif
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30 active:scale-[0.98]">
                    <x-icon :name="$icon" class="size-4" stroke="2.2" />
                    {{ $actionLabel }}
                </a>
            @endif
        </div>
    @endif
</div>
