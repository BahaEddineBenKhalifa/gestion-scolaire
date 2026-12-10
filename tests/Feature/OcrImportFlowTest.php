<?php

namespace Tests\Feature;

use App\Exceptions\OcrServiceException;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\OcrImport;
use App\Models\User;
use App\Services\OcrService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OcrImportFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ocr_client_sends_multipart_and_omits_an_empty_teacher_id(): void
    {
        config([
            'services.ocr.url' => 'http://host.docker.internal:8090/v1/extractions',
            'services.ocr.api_key' => null,
        ]);
        Http::fake(['*' => Http::response(['students' => [], 'subjects' => []])]);

        $extraction = app(OcrService::class)->extract(
            UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'),
            ['teacherId' => '', 'requestId' => 'ocr-request-1', 'includeCrops' => true],
        );

        $this->assertSame([], $extraction['students']);
        Http::assertSent(fn (ClientRequest $request) => $request->hasFile('file', null, 'releve.pdf')
            && ! str_contains($request->body(), 'name="teacherId"')
            && str_contains($request->body(), 'name="requestId"')
            && str_contains($request->body(), 'ocr-request-1')
            && str_contains($request->body(), 'name="includeCrops"'));
    }

    public function test_ocr_client_reports_problem_json_errors(): void
    {
        Http::fake(['*' => Http::response([
            'status' => 422,
            'code' => 'invalid_file',
            'detail' => 'Le document est illisible.',
        ], 422, ['Content-Type' => 'application/problem+json'])]);

        try {
            app(OcrService::class)->extract(UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'));
            $this->fail('Une réponse HTTP non réussie doit déclencher une exception.');
        } catch (OcrServiceException $exception) {
            $this->assertSame(422, $exception->httpStatus);
            $this->assertSame('invalid_file', $exception->problemCode);
            $this->assertSame('Le document est illisible.', $exception->getMessage());
        }

    }

    public function test_ocr_client_rejects_invalid_json(): void
    {
        Http::fake(['*' => Http::response('not-json', 200)]);
        $this->expectException(OcrServiceException::class);
        $this->expectExceptionMessage('Le service OCR a renvoyé un JSON invalide.');

        app(OcrService::class)->extract(UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'));
    }

    public function test_ocr_client_converts_connection_failures_to_a_domain_error(): void
    {
        Http::fake(['*' => Http::failedConnection('service unavailable')]);

        try {
            app(OcrService::class)->extract(UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'));
            $this->fail('Une erreur de connexion doit être remontée.');
        } catch (OcrServiceException $exception) {
            $this->assertSame('connection_error', $exception->problemCode);
            $this->assertNull($exception->httpStatus);
        }
    }

    public function test_import_creates_pending_notes_and_preserves_unmatched_and_special_cells_until_explicit_validation(): void
    {
        Storage::fake('local');
        [$enseignement, $eleve, $maitre] = $this->createTeaching();
        $scolarite = User::factory()->create(['role' => User::ROLE_SCOLARITE]);
        $crop = base64_encode("\x89PNG\r\n\x1a\n");
        Http::fake(['*' => Http::response([
            'subjects' => [['id' => 'MAT-01']],
            'students' => [
                [
                    'id' => $eleve->matricule,
                    'grades' => [
                        'MAT-01' => [
                            'status' => 'uncertain',
                            'value' => 16,
                            'mark' => '16',
                            'confidence' => 0.81,
                            'flags' => ['low_confidence'],
                            'candidates' => [16, 18],
                            'cropPng' => $crop,
                        ],
                    ],
                ],
                [
                    'id' => $eleve->matricule,
                    'grades' => ['MAT-INCONNUE' => ['status' => 'ok', 'value' => 11]],
                ],
                [
                    'id' => 'UNKNOWN-99',
                    'grades' => ['MAT-01' => ['status' => 'ok', 'value' => 12]],
                ],
                [
                    'id' => $eleve->matricule,
                    'grades' => [
                        'MAT-01' => [
                            'status' => 'absent',
                            'value' => 0,
                            'mark' => 'ABS',
                        ],
                    ],
                ],
            ],
        ])]);

        $this->actingAs($scolarite)
            ->post('/scolarite/notes/importer', [
                'fichier' => UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'),
                'enseignement_id' => $enseignement->id,
                'libelle' => 'Contrôle continu',
                'date_evaluation' => '2026-11-05',
            ])
            ->assertRedirect();

        $import = OcrImport::firstOrFail();
        $note = Note::firstOrFail();
        $this->assertSame(Note::STATUT_EN_ATTENTE, $note->statut);
        $this->assertSame(Note::SOURCE_OCR, $note->source);
        $this->assertSame($import->id, $note->ocr_import_id);
        $this->assertDatabaseCount('notes', 1);
        $this->assertCount(3, $import->lignes_non_associees);
        Storage::disk('local')->assertExists($import->fichier_source);

        Http::assertSent(fn (ClientRequest $request) => $request->hasFile('file')
            && str_contains($request->body(), 'name="teacherId"')
            && str_contains($request->body(), (string) $maitre->id)
            && str_contains($request->body(), 'name="includeCrops"'));

        $this->actingAs($scolarite)
            ->get(route('scolarite.notes.importations.show', $import))
            ->assertOk()
            ->assertSee('UNKNOWN-99')
            ->assertSee('cellule speciale ou note non lisible')
            ->assertSee('Données OCR conservées');

        $this->actingAs($scolarite)
            ->get(route('scolarite.notes.verification', $note))
            ->assertOk()
            ->assertSee('Données de l’extraction OCR')
            ->assertSee('low_confidence')
            ->assertSee('data:image/png;base64,');

        $this->actingAs($scolarite)
            ->patch(route('scolarite.notes.valider', $note), [
                'libelle' => 'Contrôle corrigé',
                'valeur' => 18,
                'bareme' => 20,
                'date_evaluation' => '2026-11-05',
            ])
            ->assertRedirect(route('scolarite.notes.index'));

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'valeur' => 18,
            'statut' => Note::STATUT_VALIDEE,
            'validee_par' => $scolarite->id,
        ]);
    }

    public function test_import_persists_service_errors_without_losing_the_uploaded_document(): void
    {
        Storage::fake('local');
        [$enseignement] = $this->createTeaching();
        Http::fake(['*' => Http::response([
            'status' => 503,
            'code' => 'temporarily_unavailable',
            'detail' => 'OCR indisponible.',
        ], 503, ['Content-Type' => 'application/problem+json'])]);

        $scolarite = User::factory()->create(['role' => User::ROLE_SCOLARITE]);
        $this->actingAs($scolarite)
            ->post('/scolarite/notes/importer', [
                'fichier' => UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'),
                'enseignement_id' => $enseignement->id,
                'libelle' => 'Évaluation',
                'date_evaluation' => '2026-11-05',
            ])
            ->assertRedirect();

        $import = OcrImport::firstOrFail();
        $this->assertSame(OcrImport::STATUT_ECHEC, $import->statut);
        $this->assertSame('temporarily_unavailable', $import->erreur['code']);
        $this->assertSame(503, $import->erreur['status']);
        Storage::disk('local')->assertExists($import->fichier_source);
        $this->assertDatabaseCount('notes', 0);
    }

    public function test_import_is_completed_only_after_all_recognized_notes_are_explicitly_validated(): void
    {
        Storage::fake('local');
        [$enseignement, $eleve] = $this->createTeaching();
        Http::fake(['*' => Http::response([
            'subjects' => [['id' => 'MAT-01']],
            'students' => [[
                'id' => $eleve->matricule,
                'grades' => ['MAT-01' => ['status' => 'ok', 'value' => 14]],
            ]],
        ])]);

        $scolarite = User::factory()->create(['role' => User::ROLE_SCOLARITE]);
        $this->actingAs($scolarite)->post('/scolarite/notes/importer', [
            'fichier' => UploadedFile::fake()->create('releve.pdf', 10, 'application/pdf'),
            'enseignement_id' => $enseignement->id,
            'libelle' => 'Évaluation',
            'date_evaluation' => '2026-11-05',
        ])->assertRedirect();

        $import = OcrImport::firstOrFail();
        $note = Note::firstOrFail();
        $this->assertSame(OcrImport::STATUT_EN_ATTENTE, $import->statut);
        $this->assertSame(Note::STATUT_EN_ATTENTE, $note->statut);

        $this->actingAs($scolarite)->patch(route('scolarite.notes.valider', $note), [
            'libelle' => 'Évaluation',
            'valeur' => 14,
            'bareme' => 20,
            'date_evaluation' => '2026-11-05',
        ])->assertRedirect(route('scolarite.notes.index'));

        $this->assertSame(OcrImport::STATUT_TERMINE, $import->fresh()->statut);
    }

    private function createTeaching(): array
    {
        $maitre = User::factory()->create(['role' => User::ROLE_MAITRE]);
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

        return [$enseignement, $eleve, $maitre];
    }
}
