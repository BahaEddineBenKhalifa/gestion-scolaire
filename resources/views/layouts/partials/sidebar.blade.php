@php($user = auth()->user())

{{-- Voile du tiroir mobile --}}
<div x-show="mobileOpen" x-transition.opacity x-cloak class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" x-on:click="mobileOpen = false"></div>

<aside
    class="sidebar-rail fixed inset-y-0 left-0 z-50 flex w-72 shrink-0 -translate-x-full flex-col transition-[transform,width] duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0 lg:collapsed:w-[4.75rem]"
    x-bind:class="mobileOpen && 'translate-x-0!'"
    aria-label="Barre latérale"
>
    {{-- Marque --}}
    <div class="flex h-16 shrink-0 items-center gap-3 px-4 lg:collapsed:justify-center lg:collapsed:px-0">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white/30" title="École privée">
            <x-application-logo class="size-9 shrink-0 drop-shadow" />
            <span class="min-w-0 leading-tight lg:collapsed:hidden">
                <span class="block truncate text-[1.02rem] font-bold tracking-tight text-white">École <span class="text-indigo-300">privée</span></span>
                <span class="block truncate text-[0.72rem] font-medium text-indigo-200/70">Gestion scolaire</span>
            </span>
        </a>
        <button type="button" class="ml-auto grid size-9 place-items-center rounded-xl text-indigo-200 transition hover:bg-white/10 hover:text-white lg:hidden" x-on:click="mobileOpen = false" aria-label="Fermer le menu">
            <x-icon name="x" class="size-5" />
        </button>
    </div>

    <div class="mx-4 h-px bg-white/10 lg:collapsed:mx-auto lg:collapsed:w-8"></div>

    {{-- Filtre du menu --}}
    <div class="px-3 pb-1 pt-4 lg:collapsed:hidden">
        <label class="relative block">
            <span class="sr-only">Filtrer le menu</span>
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#8f93e0]" />
            <input type="search" x-model="navQuery" placeholder="Filtrer le menu…"
                   class="h-10 w-full rounded-2xl border border-white/10 bg-white/5 pl-9 pr-3 text-[0.8rem] text-white placeholder:text-[#8f93e0] transition focus:border-indigo-400/70 focus:bg-white/10 focus:ring-0">
        </label>
    </div>

    {{-- Navigation --}}
    <nav class="min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-3 pb-3" aria-label="Navigation principale">
        @foreach($navigation as $group)
            @php($labels = collect($group['items'])->pluck('label'))
            <div x-show="{{ \Illuminate\Support\Js::from($labels) }}.some((label) => navMatches(label))">
                <p class="px-3 pb-2 pt-5 text-[0.66rem] font-bold uppercase tracking-[0.16em] text-[#8f93e0] lg:collapsed:hidden">{{ $group['label'] }}</p>
                <div class="mx-auto my-3 hidden h-px w-6 bg-white/10 lg:collapsed:block" aria-hidden="true"></div>
                <ul class="space-y-1">
                    @foreach($group['items'] as $item)
                        @php($active = request()->routeIs(...(array) $item['active']))
                        <li x-show="navMatches(@js($item['label']))">
                            <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}" @if($active) aria-current="page" @endif
                               @class([
                                   'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[0.86rem] transition-colors lg:collapsed:justify-center lg:collapsed:px-0',
                                   'sidebar-active font-semibold text-white' => $active,
                                   'font-medium text-[#b9bceb] hover:bg-white/5 hover:text-white' => ! $active,
                               ])>
                                <x-icon :name="$item['icon']" class="size-[1.1rem]" />
                                <span class="flex-1 truncate lg:collapsed:hidden">{{ $item['label'] }}</span>
                                @if($active)
                                    <x-icon name="sparkles" class="size-4 text-white/90 lg:collapsed:hidden" />
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <p x-show="navQuery && ! {{ \Illuminate\Support\Js::from(collect($navigation)->flatMap(fn ($g) => collect($g['items'])->pluck('label'))) }}.some((label) => navMatches(label))"
           x-cloak class="px-3 py-6 text-center text-[0.78rem] text-[#b9bceb]">Aucune page ne correspond.</p>
    </nav>

    {{-- Compte : toujours visible en bas de la barre --}}
    <div class="shrink-0 space-y-2 border-t border-white/10 p-3">
        <a href="{{ route('profile.edit') }}" title="{{ $user->name }}"
           @class([
               'flex items-center gap-3 rounded-xl border p-2.5 transition lg:collapsed:justify-center lg:collapsed:border-transparent lg:collapsed:bg-transparent lg:collapsed:p-1',
               'border-indigo-400/40 bg-white/10' => request()->routeIs('profile.*'),
               'border-white/10 bg-white/5 hover:bg-white/10' => ! request()->routeIs('profile.*'),
           ])>
            <span class="relative shrink-0">
                <x-avatar :user="$user" size="sm" />
                <span class="absolute -bottom-0.5 -right-0.5 size-3 rounded-full border-2 border-navy-900 bg-emerald-400"></span>
            </span>
            <span class="min-w-0 flex-1 lg:collapsed:hidden">
                <span class="block truncate text-[0.86rem] font-semibold leading-tight text-white">{{ $user->name }}</span>
                <span class="block truncate text-[0.72rem] leading-tight text-[#8f93e0]">{{ \App\Support\Navigation::roleLabel($user->role) }}</span>
            </span>
        </a>

        <button type="button" x-on:click="toggleSidebar()"
                class="hidden w-full items-center justify-center gap-2 rounded-xl border border-white/10 px-2.5 py-2 text-[0.78rem] font-medium text-[#b9bceb] transition hover:bg-white/5 hover:text-white lg:flex"
                x-bind:aria-label="collapsed ? 'Déplier le menu' : 'Réduire le menu'" x-bind:title="collapsed ? 'Déplier le menu' : 'Réduire le menu'">
            <x-icon name="chevrons-left" class="size-4 transition-transform lg:collapsed:rotate-180" />
            <span class="lg:collapsed:hidden">Réduire le menu</span>
        </button>
    </div>
</aside>
