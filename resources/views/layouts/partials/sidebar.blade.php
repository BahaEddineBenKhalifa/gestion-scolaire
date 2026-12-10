<aside class="border-b border-slate-200 bg-white md:min-h-screen md:w-64 md:border-b-0 md:border-r">
    <div class="flex items-center justify-between gap-3 px-5 py-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 font-semibold text-slate-900">
            <span class="grid size-10 place-items-center rounded-xl bg-indigo-600 text-lg text-white">É</span>
            <span class="leading-tight">École privée<span class="block text-xs font-normal text-slate-500">Gestion scolaire</span></span>
        </a>
        <div class="text-right md:hidden">
            <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
            <div class="text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </div>

    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 md:block md:space-y-1 md:px-3 md:pb-6" aria-label="Navigation principale">
        @php($role = auth()->user()->role)

        @if($role === \App\Models\User::ROLE_ADMIN)
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Vue d’ensemble</x-nav-link>
            <x-nav-link :href="route('admin.utilisateurs.index')" :active="request()->routeIs('admin.utilisateurs.*')">Utilisateurs</x-nav-link>
            <x-nav-link :href="route('admin.classes.index')" :active="request()->routeIs('admin.classes.*')">Classes</x-nav-link>
            <x-nav-link :href="route('admin.matieres.index')" :active="request()->routeIs('admin.matieres.*')">Matières</x-nav-link>
            <x-nav-link :href="route('admin.annees-scolaires.index')" :active="request()->routeIs('admin.annees-scolaires.*')">Années scolaires</x-nav-link>
            <x-nav-link :href="route('admin.eleves.index')" :active="request()->routeIs('admin.eleves.*')">Élèves</x-nav-link>
            <x-nav-link :href="route('admin.enseignements.index')" :active="request()->routeIs('admin.enseignements.*')">Affectations</x-nav-link>
        @elseif($role === \App\Models\User::ROLE_SCOLARITE)
            <x-nav-link :href="route('scolarite.dashboard')" :active="request()->routeIs('scolarite.dashboard')">Vue d’ensemble</x-nav-link>
            <x-nav-link :href="route('scolarite.paiements.index')" :active="request()->routeIs('scolarite.paiements.*')">Paiements</x-nav-link>
            <x-nav-link :href="route('scolarite.notes.index')" :active="request()->routeIs('scolarite.notes.*')">Vérification des notes</x-nav-link>
            <x-nav-link :href="route('scolarite.reclamations.index')" :active="request()->routeIs('scolarite.reclamations.*')">Réclamations</x-nav-link>
            <x-nav-link :href="route('scolarite.emplois-du-temps.index')" :active="request()->routeIs('scolarite.emplois-du-temps.*')">Emplois du temps</x-nav-link>
        @elseif($role === \App\Models\User::ROLE_MAITRE)
            <x-nav-link :href="route('maitre.dashboard')" :active="request()->routeIs('maitre.dashboard')">Vue d’ensemble</x-nav-link>
            <x-nav-link :href="route('maitre.emplois-du-temps.index')" :active="request()->routeIs('maitre.emplois-du-temps.*')">Mon planning</x-nav-link>
            <x-nav-link :href="route('maitre.presences.index')" :active="request()->routeIs('maitre.presences.*')">Présences</x-nav-link>
            <x-nav-link :href="route('maitre.notes.index')" :active="request()->routeIs('maitre.notes.*')">Notes</x-nav-link>
            <x-nav-link :href="route('maitre.reclamations.index')" :active="request()->routeIs('maitre.reclamations.*')">Réclamations</x-nav-link>
        @elseif($role === \App\Models\User::ROLE_PARENT)
            <x-nav-link :href="route('parent.dashboard')" :active="request()->routeIs('parent.dashboard')">Vue d’ensemble</x-nav-link>
            <x-nav-link :href="route('parent.enfants.index')" :active="request()->routeIs('parent.enfants.*')">Mes enfants</x-nav-link>
            <x-nav-link :href="route('parent.paiements.index')" :active="request()->routeIs('parent.paiements.*')">Paiements</x-nav-link>
            <x-nav-link :href="route('parent.reclamations.index')" :active="request()->routeIs('parent.reclamations.*')">Réclamations</x-nav-link>
        @endif
    </nav>

    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-sm md:hidden">
        <a href="{{ route('profile.edit') }}" class="font-medium text-indigo-700">Mon profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="font-medium text-slate-600">Déconnexion</button>
        </form>
    </div>

    <div class="hidden border-t border-slate-100 px-5 py-4 md:block">
        <p class="truncate text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
        <p class="mb-3 text-xs capitalize text-slate-500">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('profile.edit') }}" class="font-medium text-indigo-700 hover:text-indigo-900">Mon profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="font-medium text-slate-500 hover:text-slate-800">Déconnexion</button>
            </form>
        </div>
    </div>
</aside>
