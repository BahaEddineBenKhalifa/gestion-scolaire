<?php

namespace Tests\Feature;

use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Presence;
use App\Models\Reclamation;
use App\Models\User;
use App\Support\Agenda;
use Database\Seeders\EcoleAlmasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private function seance(Enseignement $enseignement, string $jour, string $de, string $a, string $salle = 'B2'): EmploiDuTemps
    {
        return EmploiDuTemps::create(['enseignement_id' => $enseignement->id, 'jour_semaine' => $jour, 'heure_debut' => $de, 'heure_fin' => $a, 'salle' => $salle]);
    }

    public function test_sessions_are_placed_by_time_and_overlapping_ones_share_the_width(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        [$a, $b] = Enseignement::with(['matiere', 'classe', 'maitre'])->take(2)->get()->all();
        $this->seance($a, 'lundi', '08:00', '09:00');
        $this->seance($b, 'lundi', '08:30', '10:00', 'B3');
        $this->seance($a, 'lundi', '10:00', '11:00');

        $agenda = Agenda::semaine(EmploiDuTemps::with(['enseignement.matiere', 'enseignement.classe', 'enseignement.maitre'])->get(), 'parent', Carbon::parse('2026-12-07 09:00'));
        $lundi = $agenda['colonnes'][0];

        $this->assertSame([8, 17], [$agenda['debut'], $agenda['fin']]);
        $this->assertTrue($lundi['aujourdhui']);
        $this->assertSame(Agenda::HEURE_PX, $agenda['maintenant']);
        $this->assertSame(
            [[0, 0, 2], [36, 1, 2], [144, 0, 1]],
            array_map(fn ($s) => [$s['top'], $s['voie'], $s['voies']], $lundi['seances']),
        );
        $this->assertSame('Hela Ben Amor', $lundi['seances'][0]['detail']);
        $this->assertCount(6, $agenda['colonnes']);
    }

    public function test_teacher_and_parent_see_the_week_as_an_agenda(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $enseignement = Enseignement::with('matiere')->firstOrFail();
        $seance = $this->seance($enseignement, 'mardi', '09:00', '10:30');

        $this->actingAs(User::where('role', User::ROLE_MAITRE)->firstOrFail())
            ->get('/maitre/emplois-du-temps')->assertOk()
            ->assertSee($enseignement->matiere->nom)
            ->assertSee('5ème Almas')
            ->assertSee(route('maitre.presences.create', $seance), false);

        $parent = User::where('role', User::ROLE_PARENT)->firstOrFail();
        $enfant = $parent->eleves()->firstOrFail();
        Presence::create(['emploi_du_temps_id' => $seance->id, 'eleve_id' => $enfant->id, 'marquee_par' => $enseignement->maitre_id, 'date_seance' => '2026-12-08', 'statut' => Presence::STATUT_ABSENT]);

        $this->actingAs($parent);
        $this->get('/parent/planning')->assertOk()
            ->assertSee($enseignement->matiere->nom)->assertSee('Hela Ben Amor')->assertSee('09:00 – 10:30')
            ->assertDontSee(route('maitre.presences.create', $seance), false);
        $this->get('/parent/enfants/'.$enfant->id.'/emploi-du-temps')->assertOk()->assertSee('Hela Ben Amor');
        $this->get('/parent/presences')->assertOk()->assertSee($enseignement->matiere->nom)->assertSee('Absent');
        $this->get('/parent')->assertOk()->assertSee('Planning')->assertSee('Présences');
    }

    public function test_scolarite_handles_a_complaint_from_its_modal_and_returns_to_the_list(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $parent = User::where('role', User::ROLE_PARENT)->firstOrFail();
        $reclamation = Reclamation::create(['auteur_id' => $parent->id, 'type' => User::ROLE_PARENT, 'sujet' => 'Horaires du mardi', 'message' => 'Question.', 'statut' => Reclamation::STATUT_OUVERTE]);

        $this->actingAs(User::where('role', User::ROLE_SCOLARITE)->firstOrFail());
        $this->get('/scolarite/reclamations/'.$reclamation->id)->assertOk()->assertSee('data-modal-form', false)->assertSee('Karim Sallem');
        $this->patch('/scolarite/reclamations/'.$reclamation->id.'/traiter', ['statut' => 'resolue'])->assertSessionHasErrors('reponse');
        $this->patch('/scolarite/reclamations/'.$reclamation->id.'/traiter', ['statut' => 'resolue', 'reponse' => 'C’est corrigé.'])
            ->assertRedirect('/scolarite/reclamations');
        $this->assertSame(Reclamation::STATUT_RESOLUE, $reclamation->fresh()->statut);
    }
}
