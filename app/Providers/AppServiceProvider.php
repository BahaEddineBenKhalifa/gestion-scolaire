<?php

namespace App\Providers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Echeancier;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\PlanEtude;
use App\Models\Presence;
use App\Models\Reclamation;
use App\Models\User;
use App\Policies\AnneeScolairePolicy;
use App\Policies\ClassePolicy;
use App\Policies\EcheancierPolicy;
use App\Policies\ElevePolicy;
use App\Policies\EmploiDuTempsPolicy;
use App\Policies\EnseignementPolicy;
use App\Policies\MatierePolicy;
use App\Policies\NotePolicy;
use App\Policies\PaiementPolicy;
use App\Policies\PlanEtudePolicy;
use App\Policies\PresencePolicy;
use App\Policies\ReclamationPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(AnneeScolaire::class, AnneeScolairePolicy::class);
        Gate::policy(Classe::class, ClassePolicy::class);
        Gate::policy(Eleve::class, ElevePolicy::class);
        Gate::policy(Matiere::class, MatierePolicy::class);
        Gate::policy(Enseignement::class, EnseignementPolicy::class);
        Gate::policy(EmploiDuTemps::class, EmploiDuTempsPolicy::class);
        Gate::policy(Presence::class, PresencePolicy::class);
        Gate::policy(Note::class, NotePolicy::class);
        Gate::policy(Echeancier::class, EcheancierPolicy::class);
        Gate::policy(Paiement::class, PaiementPolicy::class);
        Gate::policy(PlanEtude::class, PlanEtudePolicy::class);
        Gate::policy(Reclamation::class, ReclamationPolicy::class);
    }
}
