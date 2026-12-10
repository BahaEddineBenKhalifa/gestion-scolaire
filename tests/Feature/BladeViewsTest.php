<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Echeancier;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BladeViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_dashboards_render_their_own_navigation(): void
    {
        $this->assertDashboardRenders(User::ROLE_ADMIN, '/admin', 'Utilisateurs');
        $this->assertDashboardRenders(User::ROLE_SCOLARITE, '/scolarite', 'Paiements');
        $this->assertDashboardRenders(User::ROLE_MAITRE, '/maitre', 'Mon planning');
        $this->assertDashboardRenders(User::ROLE_PARENT, '/parent', 'Mes enfants');
    }

    public function test_login_is_french_and_public_registration_creates_only_a_parent_account(): void
    {
        $this->assertSame('fr', app()->getLocale());
        $this->get('/login')
            ->assertOk()
            ->assertSee('Connexion à votre espace');

        $this->postJson('/register', [])
            ->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Le champ nom complet est obligatoire.');

        $this->post('/register', [
            'name' => 'Nouveau parent',
            'email' => 'parent@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'parent@example.test',
            'role' => User::ROLE_PARENT,
            'is_active' => true,
        ]);
    }

    public function test_dashboard_redirects_to_the_authenticated_users_role_home(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_PARENT]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('parent.dashboard'));
    }

    public function test_resource_screens_render_for_their_authorized_roles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $scolarite = User::factory()->create(['role' => User::ROLE_SCOLARITE]);
        $maitre = User::factory()->create(['role' => User::ROLE_MAITRE]);
        $parent = User::factory()->create(['role' => User::ROLE_PARENT]);

        $annee = AnneeScolaire::create([
            'libelle' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'est_active' => true,
        ]);
        $classe = Classe::create([
            'annee_scolaire_id' => $annee->id,
            'nom' => 'CM2 A',
            'niveau' => 'CM2',
        ]);
        $matiere = Matiere::create(['code' => 'MAT-01', 'nom' => 'Mathématiques']);
        $enseignement = Enseignement::create([
            'maitre_id' => $maitre->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
        ]);
        $eleve = Eleve::create([
            'matricule' => 'EL-001',
            'nom' => 'Dupont',
            'prenom' => 'Amine',
            'classe_id' => $classe->id,
        ]);
        $eleve->parents()->attach($parent);
        $emploi = EmploiDuTemps::create([
            'enseignement_id' => $enseignement->id,
            'jour_semaine' => 'lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '09:00',
            'salle' => 'A1',
        ]);
        $note = Note::create([
            'enseignement_id' => $enseignement->id,
            'eleve_id' => $eleve->id,
            'libelle' => 'Évaluation 1',
            'valeur' => 15,
            'bareme' => 20,
            'date_evaluation' => '2026-11-01',
            'source' => Note::SOURCE_MANUELLE,
            'statut' => Note::STATUT_EN_ATTENTE,
        ]);
        $noteValidee = Note::create([
            'enseignement_id' => $enseignement->id,
            'eleve_id' => $eleve->id,
            'libelle' => 'Évaluation validée',
            'valeur' => 16,
            'bareme' => 20,
            'date_evaluation' => '2026-11-02',
            'source' => Note::SOURCE_MANUELLE,
            'statut' => Note::STATUT_VALIDEE,
            'validee_par' => $scolarite->id,
            'validee_le' => now(),
        ]);
        Presence::create([
            'emploi_du_temps_id' => $emploi->id,
            'eleve_id' => $eleve->id,
            'marquee_par' => $maitre->id,
            'date_seance' => '2026-11-02',
            'statut' => Presence::STATUT_PRESENT,
        ]);
        $echeancier = Echeancier::create([
            'eleve_id' => $eleve->id,
            'annee_scolaire_id' => $annee->id,
            'libelle' => 'Premier trimestre',
            'montant_du' => 500,
            'date_echeance' => '2026-10-01',
        ]);
        $paiement = Paiement::create([
            'eleve_id' => $eleve->id,
            'echeancier_id' => $echeancier->id,
            'declare_par' => $parent->id,
            'montant' => 250,
            'date_paiement' => '2026-10-01',
            'mode' => 'Virement',
            'justificatif' => 'test/justificatif.pdf',
            'statut' => Paiement::STATUT_EN_ATTENTE,
        ]);
        $reclamationParent = Reclamation::create([
            'auteur_id' => $parent->id,
            'eleve_id' => $eleve->id,
            'type' => User::ROLE_PARENT,
            'sujet' => 'Question sur le dossier',
            'message' => 'Demande de précision.',
            'statut' => Reclamation::STATUT_OUVERTE,
        ]);
        $reclamationMaitre = Reclamation::create([
            'auteur_id' => $maitre->id,
            'type' => User::ROLE_MAITRE,
            'sujet' => 'Demande pédagogique',
            'message' => 'Demande de suivi.',
            'statut' => Reclamation::STATUT_OUVERTE,
        ]);

        $this->actingAs($admin);
        foreach ([
            '/admin/utilisateurs',
            '/admin/utilisateurs/create',
            '/admin/utilisateurs/'.$parent->id.'/edit',
            '/admin/classes',
            '/admin/classes/create',
            '/admin/classes/'.$classe->id.'/edit',
            '/admin/matieres',
            '/admin/matieres/create',
            '/admin/matieres/'.$matiere->id.'/edit',
            '/admin/annees-scolaires',
            '/admin/annees-scolaires/create',
            '/admin/annees-scolaires/'.$annee->id.'/edit',
            '/admin/eleves',
            '/admin/eleves/create',
            '/admin/eleves/'.$eleve->id.'/edit',
            '/admin/enseignements',
            '/admin/enseignements/create',
            '/admin/enseignements/'.$enseignement->id.'/edit',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($scolarite);
        foreach ([
            '/scolarite',
            '/scolarite/paiements',
            '/scolarite/paiements/'.$paiement->id,
            '/scolarite/notes',
            '/scolarite/notes/'.$note->id.'/verification',
            '/scolarite/reclamations',
            '/scolarite/reclamations/'.$reclamationParent->id,
            '/scolarite/emplois-du-temps',
            '/scolarite/emplois-du-temps/create',
            '/scolarite/emplois-du-temps/'.$emploi->id.'/edit',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($maitre);
        foreach ([
            '/maitre',
            '/maitre/emplois-du-temps',
            '/maitre/presences',
            '/maitre/emplois-du-temps/'.$emploi->id.'/appel',
            '/maitre/notes',
            '/maitre/reclamations',
            '/maitre/reclamations/create',
            '/maitre/reclamations/'.$reclamationMaitre->id,
        ] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/maitre/notes/create')
            ->assertOk()
            ->assertSee('Amine Dupont')
            ->assertSee('data-enseignement="'.$enseignement->id.'"', false);
        $this->get('/maitre/notes/'.$note->id.'/edit')
            ->assertOk()
            ->assertSee('Amine Dupont');

        $this->actingAs($parent);
        $this->get('/parent/enfants/'.$eleve->id.'/notes')
            ->assertOk()
            ->assertSee('Évaluation validée')
            ->assertDontSee('Évaluation 1');
        foreach ([
            '/parent',
            '/parent/enfants',
            '/parent/enfants/'.$eleve->id.'/emploi-du-temps',
            '/parent/enfants/'.$eleve->id.'/presences',
            '/parent/enfants/'.$eleve->id.'/echeancier',
            '/parent/paiements',
            '/parent/paiements/create',
            '/parent/paiements/'.$paiement->id,
            '/parent/reclamations',
            '/parent/reclamations/create',
            '/parent/reclamations/'.$reclamationParent->id,
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    private function assertDashboardRenders(string $role, string $url, string $navigationLabel): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->get($url)
            ->assertOk()
            ->assertSee('Navigation principale')
            ->assertSee($navigationLabel);
    }
}
