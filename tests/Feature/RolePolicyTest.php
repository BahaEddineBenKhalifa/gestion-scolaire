<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Presence;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RolePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_only_view_their_children_and_validated_notes(): void
    {
        $parent = User::factory()->create(['role' => User::ROLE_PARENT]);
        $teacher = User::factory()->create(['role' => User::ROLE_MAITRE]);
        [$classe, $enseignement] = $this->createTeaching($teacher);
        $ownEleve = $this->createEleve($classe, 'OWN-001');
        $otherEleve = $this->createEleve($classe, 'OTHER-001');
        $ownEleve->parents()->attach($parent);

        $validatedNote = $this->createNote($enseignement, $ownEleve, Note::STATUT_VALIDEE);
        $pendingNote = $this->createNote($enseignement, $ownEleve, Note::STATUT_EN_ATTENTE);
        $otherChildNote = $this->createNote($enseignement, $otherEleve, Note::STATUT_VALIDEE);

        $this->assertTrue(Gate::forUser($parent)->allows('view', $ownEleve));
        $this->assertFalse(Gate::forUser($parent)->allows('view', $otherEleve));
        $this->assertTrue(Gate::forUser($parent)->allows('view', $validatedNote));
        $this->assertFalse(Gate::forUser($parent)->allows('view', $pendingNote));
        $this->assertFalse(Gate::forUser($parent)->allows('view', $otherChildNote));
    }

    public function test_teacher_is_limited_to_assigned_classes_and_teaching_sessions(): void
    {
        $teacher = User::factory()->create(['role' => User::ROLE_MAITRE]);
        $otherTeacher = User::factory()->create(['role' => User::ROLE_MAITRE]);
        [$ownClass, $ownTeaching] = $this->createTeaching($teacher, 'OWN');
        [$otherClass, $otherTeaching] = $this->createTeaching($otherTeacher, 'OTHER');
        $ownSlot = EmploiDuTemps::create([
            'enseignement_id' => $ownTeaching->id,
            'jour_semaine' => 'lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '09:00',
        ]);
        $otherSlot = EmploiDuTemps::create([
            'enseignement_id' => $otherTeaching->id,
            'jour_semaine' => 'mardi',
            'heure_debut' => '08:00',
            'heure_fin' => '09:00',
        ]);

        $this->assertTrue(Gate::forUser($teacher)->allows('view', $ownClass));
        $this->assertFalse(Gate::forUser($teacher)->allows('view', $otherClass));
        $this->assertTrue(Gate::forUser($teacher)->allows('create', [Presence::class, $ownSlot]));
        $this->assertFalse(Gate::forUser($teacher)->allows('create', [Presence::class, $otherSlot]));
    }

    private function createTeaching(User $teacher, string $suffix = 'A'): array
    {
        $annee = AnneeScolaire::create([
            'libelle' => '2026-2027-'.$suffix,
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'est_active' => true,
        ]);
        $classe = Classe::create([
            'annee_scolaire_id' => $annee->id,
            'nom' => 'Classe '.$suffix,
            'niveau' => 'CM2',
        ]);
        $matiere = Matiere::create([
            'code' => 'MAT-'.$suffix,
            'nom' => 'Mathématiques',
        ]);
        $enseignement = Enseignement::create([
            'maitre_id' => $teacher->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
        ]);

        return [$classe, $enseignement];
    }

    private function createEleve(Classe $classe, string $matricule): Eleve
    {
        return Eleve::create([
            'matricule' => $matricule,
            'nom' => 'Dupont',
            'prenom' => $matricule,
            'classe_id' => $classe->id,
        ]);
    }

    private function createNote(Enseignement $enseignement, Eleve $eleve, string $statut): Note
    {
        return Note::create([
            'enseignement_id' => $enseignement->id,
            'eleve_id' => $eleve->id,
            'libelle' => 'Évaluation 1',
            'valeur' => 15,
            'bareme' => 20,
            'date_evaluation' => '2026-11-01',
            'source' => Note::SOURCE_MANUELLE,
            'statut' => $statut,
        ]);
    }
}
