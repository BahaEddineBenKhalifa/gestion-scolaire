<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Enseignement;
use App\Models\Note;
use App\Models\OcrImport;
use App\Models\User;
use App\Support\ReleveOcr;
use Database\Seeders\EcoleAlmasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReleveOcrGridTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirm_cells_turn_green_only_when_confident_and_on_a_quarter_point(): void
    {
        $this->assertTrue(ReleveOcr::concordante(12.75, 0.77));
        $this->assertTrue(ReleveOcr::concordante(9.0, 0.20));
        $this->assertFalse(ReleveOcr::concordante(9.0, 0.18));   // confiance < 20 % : reste jaune
        $this->assertFalse(ReleveOcr::concordante(4.06, 0.89));  // pas un quart de point : reste jaune
        $this->assertFalse(ReleveOcr::concordante(null, 0.90));
        $this->assertFalse(ReleveOcr::concordante(25.0, 0.90));  // hors barème
    }

    public function test_demo_seeder_maps_the_sheet_identifiers_and_is_idempotent(): void
    {
        $this->seed(EcoleAlmasSeeder::class);
        $this->seed(EcoleAlmasSeeder::class);

        $enseignant = User::findOrFail(EcoleAlmasSeeder::ENSEIGNANT_ID);
        $this->assertSame(User::ROLE_MAITRE, $enseignant->role);
        $this->assertSame(13, Eleve::where('classe_id', Classe::where('nom', '5ème Almas')->value('id'))->count());
        $this->assertSame(4, Enseignement::where('maitre_id', $enseignant->id)->count());
        $this->assertDatabaseHas('eleves', ['matricule' => '32011']);
        $this->assertDatabaseHas('matieres', ['code' => '20057', 'nom' => 'Règles de langue']);
    }

    public function test_a_multi_subject_sheet_is_mapped_then_validated_from_the_grid(): void
    {
        Storage::fake('local');
        $this->seed(EcoleAlmasSeeder::class);
        $scolarite = User::factory()->create(['role' => User::ROLE_SCOLARITE]);
        $reference = Enseignement::where('maitre_id', EcoleAlmasSeeder::ENSEIGNANT_ID)->firstOrFail();
        $crop = base64_encode("\x89PNG\r\n\x1a\n");

        Http::fake(['*' => Http::response([
            'sheet' => ['className' => 'السنة خامسة ألماس', 'teacher' => ['id' => '40030', 'idConfidence' => 0.99]],
            'subjects' => [['id' => '20016', 'label' => 'التواصل الشفوي'], ['id' => '20024', 'label' => 'قراءة و فهم']],
            'students' => [
                ['id' => '32011', 'name' => 'إلين سلام', 'grades' => [
                    '20016' => ['status' => 'review', 'reviewLevel' => 'confirm', 'value' => 12.75, 'confidence' => 0.77, 'flags' => ['low_confidence'], 'cropPng' => $crop],
                    '20024' => ['status' => 'ok', 'value' => 19, 'confidence' => 0.98],
                ]],
                ['id' => '32029', 'name' => 'جميلة بعبو', 'grades' => [
                    '20016' => ['status' => 'review', 'reviewLevel' => 'check', 'value' => 11, 'candidates' => [['value' => 11, 'suggested' => true], ['value' => 17, 'suggested' => false]]],
                    '20024' => ['status' => 'error', 'value' => null, 'raw' => '10,105', 'flags' => ['not_a_number']],
                ]],
                ['id' => '99999', 'name' => 'Inconnu', 'grades' => ['20016' => ['status' => 'ok', 'value' => 10]]],
            ],
            'summary' => ['cells' => 5, 'ok' => 2, 'review' => 2, 'error' => 1, 'empty' => 0],
        ])]);

        $this->actingAs($scolarite)->post('/scolarite/notes/importer', [
            'fichier' => UploadedFile::fake()->create('1.pdf', 10, 'application/pdf'),
            'enseignement_id' => $reference->id,
            'libelle' => 'Trimestre 1',
            'date_evaluation' => '2026-12-10',
        ])->assertRedirect();

        $import = OcrImport::firstOrFail();
        $parCode = Enseignement::with('matiere')->where('maitre_id', EcoleAlmasSeeder::ENSEIGNANT_ID)->get()
            ->keyBy(fn ($e) => $e->matiere->code);

        // Chaque colonne de la fiche est rattachée à sa propre matière, pas seulement celle choisie.
        $this->assertSame(3, $import->notes()->count());
        $this->assertDatabaseHas('notes', ['ocr_import_id' => $import->id, 'enseignement_id' => $parCode['20024']->id, 'valeur' => 19]);

        $this->actingAs($scolarite)->get(route('scolarite.notes.importations.show', $import))
            ->assertOk()
            ->assertSee('Relevé lu par l’OCR')
            ->assertSee('Correspond à l’enseignant choisi')
            ->assertSee('2/3')
            ->assertSee('seront enregistrée(s)', false);

        // 12,75 « à confirmer » à 77 % s'affiche en vert (concordante) ; la cellule « check » reste rouge.
        $compteurs = ReleveOcr::grille($import->fresh())['compteurs'];
        $this->assertSame([1, 0, 1], [$compteurs['concordant'], $compteurs['confirm'], $compteurs['check']]);

        // Une valeur hors barème est refusée sans rien enregistrer.
        $this->actingAs($scolarite)->patch(route('scolarite.notes.importations.valider', $import), [
            'cellules' => ['32011' => ['20016' => '25']],
        ])->assertSessionHasErrors('cellules.32011.20016');
        $this->assertSame(0, $import->notes()->where('statut', Note::STATUT_VALIDEE)->count());

        // Confirmation, correction et saisie d'une cellule illisible ; l'élève inconnu est ignoré.
        $this->actingAs($scolarite)->patch(route('scolarite.notes.importations.valider', $import), [
            'cellules' => [
                '32011' => ['20016' => '12,75', '20024' => '19'],
                '32029' => ['20016' => '17', '20024' => '10,75'],
                '99999' => ['20016' => '10'],
            ],
        ])->assertRedirect(route('scolarite.notes.importations.show', $import));

        $eleve = fn ($matricule) => Eleve::where('matricule', $matricule)->value('id');
        $this->assertDatabaseHas('notes', ['eleve_id' => $eleve('32029'), 'enseignement_id' => $parCode['20016']->id, 'valeur' => 17, 'statut' => Note::STATUT_VALIDEE, 'validee_par' => $scolarite->id]);
        $this->assertDatabaseHas('notes', ['eleve_id' => $eleve('32029'), 'enseignement_id' => $parCode['20024']->id, 'valeur' => 10.75, 'statut' => Note::STATUT_VALIDEE]);
        $this->assertSame(4, $import->notes()->where('statut', Note::STATUT_VALIDEE)->count());
        $this->assertSame(0, $import->notes()->where('statut', Note::STATUT_EN_ATTENTE)->count());

        // Les deux élèves du relevé dans la classe ont leurs 2 notes : le lot est terminé.
        // (13 élèves dans la classe de démo, mais seuls ceux de la fiche comptent.)
        $this->assertSame(OcrImport::STATUT_TERMINE, $import->fresh()->statut);
    }
}
