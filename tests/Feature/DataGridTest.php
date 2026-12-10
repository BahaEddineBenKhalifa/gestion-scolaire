<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataGridTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_can_be_searched_filtered_and_sorted_from_the_query_string(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $annee = AnneeScolaire::create(['libelle' => '2026-2027', 'date_debut' => '2026-09-01', 'date_fin' => '2027-06-30', 'est_active' => true]);
        $sixieme = Classe::create(['annee_scolaire_id' => $annee->id, 'nom' => '6ème A', 'niveau' => '6ème', 'section' => 'A', 'capacite' => 30]);
        $cinquieme = Classe::create(['annee_scolaire_id' => $annee->id, 'nom' => '5ème B', 'niveau' => '5ème', 'section' => 'B', 'capacite' => 30]);
        Eleve::create(['matricule' => 'EL-1', 'nom' => 'Zitouni', 'prenom' => 'Amel', 'date_naissance' => '2014-01-01', 'classe_id' => $sixieme->id, 'is_active' => true]);
        Eleve::create(['matricule' => 'EL-2', 'nom' => 'Ben Ali', 'prenom' => 'Sami', 'date_naissance' => '2014-01-01', 'classe_id' => $cinquieme->id, 'is_active' => true]);
        Eleve::create(['matricule' => 'EL-3', 'nom' => 'Mansour', 'prenom' => 'Lina', 'date_naissance' => '2014-01-01', 'classe_id' => $sixieme->id, 'is_active' => false]);

        $this->actingAs($admin);

        // Recherche insensible à la casse, sur le nom comme sur le matricule.
        $this->get('/admin/eleves?q=ZITOU')->assertOk()->assertSee('Zitouni')->assertDontSee('Mansour');
        $this->get('/admin/eleves?q=el-2')->assertOk()->assertSee('Ben Ali')->assertDontSee('Zitouni');

        // Les jokers SQL saisis sont cherchés tels quels.
        $this->get('/admin/eleves?q=%25')->assertOk()->assertDontSee('Zitouni');

        // Filtres combinés.
        $this->get('/admin/eleves?classe='.$sixieme->id.'&statut=1')->assertOk()
            ->assertSee('Zitouni')->assertDontSee('Mansour')->assertDontSee('Ben Ali');

        // Tri sur une colonne liée, dans les deux sens.
        $this->get('/admin/eleves?sort=classe&dir=asc')->assertOk()->assertSeeInOrder(['Ben Ali', 'Zitouni']);
        $this->get('/admin/eleves?sort=nom&dir=desc')->assertOk()->assertSeeInOrder(['Zitouni', 'Mansour', 'Ben Ali']);

        // Une clé de tri ou une taille de page inconnues sont ignorées.
        $this->get('/admin/eleves?sort=password&dir=sideways&per_page=5000')->assertOk()
            ->assertSeeInOrder(['Ben Ali', 'Mansour', 'Zitouni']);
    }

    public function test_pagination_keeps_the_active_criteria_in_its_links(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'name' => 'Admin']);
        User::factory()->count(12)->create(['role' => User::ROLE_PARENT]);

        $this->actingAs($admin)
            ->get('/admin/utilisateurs?role=parent&per_page=10')
            ->assertOk()
            ->assertSee('1–10', false)
            ->assertSee('sur <span class="font-semibold text-slate-800">12</span>', false)
            ->assertSee('role=parent&amp;per_page=10&amp;page=2', false);
    }
}
