<?php

namespace Tests\Feature;

use App\Models\Eleve;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\PlanEtude;
use App\Models\User;
use App\Support\SituationFinanciere;
use Database\Seeders\EcoleAlmasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FraisScolariteTest extends TestCase
{
    use RefreshDatabase;

    private function compte(string $role): User
    {
        return User::where('role', $role)->firstOrFail();
    }

    private function eleve(string $matricule = EcoleAlmasSeeder::ENFANT_DU_PARENT): Eleve
    {
        return Eleve::where('matricule', $matricule)->firstOrFail();
    }

    public function test_the_seeder_holds_only_the_school_of_the_sheet(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $this->seed(EcoleAlmasSeeder::class);

        $this->assertSame(4, User::count());
        foreach ([User::ROLE_ADMIN, User::ROLE_SCOLARITE, User::ROLE_MAITRE, User::ROLE_PARENT] as $role) {
            $this->assertSame(1, User::where('role', $role)->count());
        }
        $this->assertSame(EcoleAlmasSeeder::ENSEIGNANT_ID, $this->compte(User::ROLE_MAITRE)->id);
        $this->assertSame(13, Eleve::count());
        $this->assertSame([EcoleAlmasSeeder::ENFANT_DU_PARENT], $this->compte(User::ROLE_PARENT)->eleves()->pluck('matricule')->all());
        $this->assertSame(0, Note::count());
        $this->assertSame(0, Paiement::count());
        $this->assertSame(1000.0, PlanEtude::with('tranches')->sole()->montantTotal());
    }

    public function test_payments_settle_the_tranches_in_order_of_their_due_dates(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $eleve = $this->eleve();
        $scolarite = $this->compte(User::ROLE_SCOLARITE);
        $payer = fn (float $montant, string $statut = Paiement::STATUT_VALIDE) => Paiement::create([
            'eleve_id' => $eleve->id, 'declare_par' => $scolarite->id, 'montant' => $montant,
            'date_paiement' => '2025-10-01', 'mode' => 'Espèces', 'statut' => $statut,
        ]);

        $payer(100);
        $payer(400);
        $payer(250, Paiement::STATUT_EN_ATTENTE);   // pas encore compté
        $payer(999, Paiement::STATUT_REJETE);       // jamais compté

        // 2 février 2026 : les tranches de septembre et de janvier sont échues.
        $s = SituationFinanciere::pour($eleve, Carbon::parse('2026-02-02'));
        $this->assertSame([1000.0, 500.0, 500.0, 250.0], [$s->total, $s->paye, $s->reste(), $s->enAttente]);
        $this->assertSame(
            [[400.0, 0.0, 'reglee'], [100.0, 200.0, 'en_retard'], [0.0, 300.0, 'a_venir']],
            $s->tranches->map(fn ($l) => [$l['paye'], $l['reste'], $l['etat']])->all(),
        );
        $this->assertSame(200.0, $s->retard);
        $this->assertSame('en_retard', $s->etat());
    }

    public function test_each_role_reaches_only_its_own_modules(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $eleve = $this->eleve();
        $plan = PlanEtude::sole();

        $acces = [
            User::ROLE_ADMIN => ['/admin/plans-etudes', '/admin/plans-etudes/create', '/admin/plans-etudes/'.$plan->id.'/edit'],
            User::ROLE_SCOLARITE => ['/scolarite/frais', '/scolarite/frais/'.$eleve->id, '/scolarite/frais/'.$eleve->id.'/encaisser', '/scolarite/paiements', '/scolarite/notes', '/scolarite/reclamations'],
            User::ROLE_MAITRE => ['/maitre/notes', '/maitre/reclamations'],
            User::ROLE_PARENT => ['/parent', '/parent/notes', '/parent/frais', '/parent/enfants/'.$eleve->id.'/notes', '/parent/enfants/'.$eleve->id.'/echeancier', '/parent/paiements/create'],
        ];

        foreach ($acces as $role => $urls) {
            $this->actingAs($this->compte($role));
            foreach ($urls as $url) {
                $this->get($url)->assertOk();
            }
            foreach ($acces as $autre => $urlsAutres) {
                if ($autre !== $role) {
                    $this->get($urlsAutres[0])->assertForbidden();
                }
            }
        }

        // Un parent ne voit pas les frais d'un enfant qui n'est pas le sien.
        $this->actingAs($this->compte(User::ROLE_PARENT))
            ->get('/parent/enfants/'.$this->eleve('32029')->id.'/echeancier')->assertForbidden();
    }

    public function test_admin_defines_a_plan_and_scolarite_cashes_a_payment_the_parent_then_sees(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $eleve = $this->eleve();
        $plan = PlanEtude::sole();

        // L'administration modifie le plan : lignes vides ignorées, au moins une tranche exigée.
        $this->actingAs($this->compte(User::ROLE_ADMIN));
        $this->put('/admin/plans-etudes/'.$plan->id, [
            'annee_scolaire_id' => $plan->annee_scolaire_id, 'niveau' => $plan->niveau, 'libelle' => 'Frais 5ème',
            'tranches' => [['libelle' => '', 'montant' => '', 'date_echeance' => '']],
        ])->assertSessionHasErrors('tranches');
        $this->put('/admin/plans-etudes/'.$plan->id, [
            'annee_scolaire_id' => $plan->annee_scolaire_id, 'niveau' => $plan->niveau, 'libelle' => 'Frais 5ème',
            'tranches' => [
                ['libelle' => 'Septembre', 'montant' => '600', 'date_echeance' => '2025-09-15'],
                ['libelle' => '', 'montant' => '', 'date_echeance' => ''],
                ['libelle' => 'Février', 'montant' => '600', 'date_echeance' => '2026-02-15'],
            ],
        ])->assertRedirect('/admin/plans-etudes');
        $this->assertSame(1200.0, $plan->fresh()->load('tranches')->montantTotal());

        // La scolarité encaisse 100 DT au guichet : validé tout de suite.
        $this->actingAs($this->compte(User::ROLE_SCOLARITE));
        $this->post('/scolarite/frais/'.$eleve->id.'/encaisser', ['montant' => '100', 'date_paiement' => today()->toDateString(), 'mode' => 'Espèces'])
            ->assertRedirect('/scolarite/frais/'.$eleve->id);
        $this->assertDatabaseHas('paiements', ['eleve_id' => $eleve->id, 'montant' => 100, 'statut' => Paiement::STATUT_VALIDE, 'valide_par' => $this->compte(User::ROLE_SCOLARITE)->id]);
        $this->get('/scolarite/frais')->assertSee('1 100,00 DT');

        // Le parent voit le même solde.
        $this->actingAs($this->compte(User::ROLE_PARENT))
            ->get('/parent/frais')->assertOk()->assertSee('100,00 DT')->assertSee('1 100,00 DT')->assertSee('Février');
    }
}
