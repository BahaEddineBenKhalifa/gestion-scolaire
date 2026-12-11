<?php

namespace App\Http\Controllers\Scolarite;

use App\Exceptions\OcrServiceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\ImporterNotesRequest;
use App\Http\Requests\Scolarite\ValiderNoteRequest;
use App\Models\Eleve;
use App\Models\Enseignement;
use App\Models\Note;
use App\Models\OcrImport;
use App\Services\OcrService;
use App\Support\DataGrid;
use App\Support\ReleveOcr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Note::class);

        $enseignements = Enseignement::with(['classe', 'matiere', 'maitre'])
            ->orderBy('id')
            ->get();

        return view('scolarite.notes.index', [
            'notes' => DataGrid::paginate(Note::with(['eleve', 'enseignement.classe', 'enseignement.matiere']), $request, [
                'search' => ['libelle', 'eleve.nom', 'eleve.prenom', 'eleve.matricule'],
                'filters' => ['statut' => 'statut', 'enseignement' => 'enseignement_id'],
                'sorts' => [
                    'eleve' => DataGrid::byRelated(Eleve::class, 'nom', 'eleve_id'),
                    'evaluation' => 'libelle',
                    'note' => 'valeur',
                    'statut' => 'statut',
                    'date' => 'date_evaluation',
                ],
                'default' => ['date', 'desc'],
            ]),
            'enseignements' => $enseignements,
            // Un relevé = une classe et un enseignant ; ses colonnes donnent les matières.
            'releves' => $enseignements
                ->groupBy(fn ($e) => $e->classe_id.'-'.$e->maitre_id)
                ->map(fn ($groupe) => [
                    'id' => $groupe->first()->id,
                    'label' => ($groupe->first()->classe?->nom ?? '—').' — '.($groupe->first()->maitre?->name ?? '—'),
                    'matieres' => $groupe->map(fn ($e) => $e->matiere?->nom)->filter()->implode(', '),
                ])->values(),
            'imports' => OcrImport::query()
                ->select(['id', 'enseignement_id', 'libelle', 'date_evaluation', 'statut', 'created_at'])
                ->with(['enseignement.classe', 'enseignement.maitre'])
                ->latest()
                ->paginate(10, ['*'], 'imports_page')
                ->withQueryString(),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['en_attente' => 'En attente', 'validee' => 'Validée']],
                'enseignement' => ['label' => 'Toutes les classes / matières', 'options' => $enseignements
                    ->mapWithKeys(fn ($e) => [$e->id => ($e->classe?->nom ?? '—').' · '.($e->matiere?->nom ?? '—')])
                    ->all()],
            ],
        ]);
    }

    public function importer(ImporterNotesRequest $request, OcrService $ocrService): RedirectResponse
    {
        $attributes = $request->validated();
        $enseignement = Enseignement::with(['classe.eleves', 'matiere'])->findOrFail($attributes['enseignement_id']);
        $fichier = $request->file('fichier');
        $fichierSource = $fichier->store('ocr-imports', 'local');

        if ($fichierSource === false) {
            throw new RuntimeException('Le fichier du relevé n’a pas pu être stocké.');
        }

        $import = OcrImport::create([
            'enseignement_id' => $enseignement->id,
            'importe_par' => $request->user()->id,
            'request_id' => (string) Str::uuid(),
            'fichier_source' => $fichierSource,
            'libelle' => $attributes['libelle'],
            'date_evaluation' => $attributes['date_evaluation'],
            'statut' => OcrImport::STATUT_EN_COURS,
        ]);

        try {
            $extraction = $ocrService->extract($fichier, [
                'requestId' => $import->request_id,
                'includeCrops' => true,
            ]);
        } catch (OcrServiceException $exception) {
            $import->update([
                'statut' => OcrImport::STATUT_ECHEC,
                'erreur' => [
                    'message' => $exception->getMessage(),
                    'status' => $exception->httpStatus,
                    'code' => $exception->problemCode,
                ],
            ]);

            return redirect()
                ->route('scolarite.notes.importations.show', $import)
                ->with('error', 'L’extraction OCR a échoué. Le lot et le fichier sont conservés pour consultation.');
        }

        // Une fiche porte plusieurs matières : chaque colonne est rattachée à l'enseignement de la même
        // classe et du même enseignant dont la matière a pour code l'identifiant de la colonne.
        $elevesParMatricule = ReleveOcr::elevesParMatricule($enseignement);
        $enseignementsParCode = ReleveOcr::enseignementsParCode($enseignement);
        $notesAcreer = [];
        $lignesNonAssociees = [];

        foreach ($extraction['students'] as $rowIndex => $student) {
            if (! is_array($student)) {
                $lignesNonAssociees[] = [
                    'row_index' => $rowIndex,
                    'reason' => 'ligne_eleve_invalide',
                    'row' => $student,
                ];

                continue;
            }

            $studentId = isset($student['id']) && is_scalar($student['id'])
                ? (string) $student['id']
                : null;
            $eleve = $studentId !== null ? $elevesParMatricule->get($studentId) : null;

            if (! $eleve) {
                $lignesNonAssociees[] = [
                    'row_index' => $rowIndex,
                    'student_id' => $studentId,
                    'reason' => 'eleve_non_reconnu_dans_la_classe',
                    'row' => $student,
                ];

                continue;
            }

            if (! isset($student['grades']) || ! is_array($student['grades']) || $student['grades'] === []) {
                $lignesNonAssociees[] = [
                    'row_index' => $rowIndex,
                    'student_id' => $studentId,
                    'reason' => 'aucune_cellule_extraite',
                    'row' => $student,
                ];

                continue;
            }

            foreach ($student['grades'] as $subjectId => $cell) {
                $subjectId = (string) $subjectId;

                $enseignementCible = $enseignementsParCode->get($subjectId);
                if (! $enseignementCible) {
                    $lignesNonAssociees[] = [
                        'row_index' => $rowIndex,
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'reason' => 'matiere_non_reconnue_pour_l_enseignement',
                        'cell' => $cell,
                    ];

                    continue;
                }

                if (! is_array($cell) || ! $this->isGradeCell($cell)) {
                    $lignesNonAssociees[] = [
                        'row_index' => $rowIndex,
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'reason' => 'cellule_speciale_ou_note_non_lisible',
                        'cell' => $cell,
                    ];

                    continue;
                }

                $valeur = (float) $cell['value'];
                if ($valeur > 9999.99) {
                    $lignesNonAssociees[] = [
                        'row_index' => $rowIndex,
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'reason' => 'valeur_hors_limite',
                        'cell' => $cell,
                    ];

                    continue;
                }

                if (array_key_exists('bareme', $cell)
                    && (! is_numeric($cell['bareme'])
                        || (float) $cell['bareme'] <= 0
                        || (float) $cell['bareme'] > 9999.99)) {
                    $lignesNonAssociees[] = [
                        'row_index' => $rowIndex,
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'reason' => 'bareme_non_valide',
                        'cell' => $cell,
                    ];

                    continue;
                }

                $bareme = isset($cell['bareme']) ? (float) $cell['bareme'] : 20;

                $notesAcreer[] = [
                    'enseignement_id' => $enseignementCible->id,
                    'ocr_import_id' => $import->id,
                    'eleve_id' => $eleve->id,
                    'libelle' => $attributes['libelle'],
                    'valeur' => $valeur,
                    'bareme' => $bareme,
                    'date_evaluation' => $attributes['date_evaluation'],
                    'source' => Note::SOURCE_OCR,
                    'statut' => Note::STATUT_EN_ATTENTE,
                    'fichier_source' => $fichierSource,
                    'donnees_ocr' => [
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'cell' => $cell,
                    ],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if ($notesAcreer === [] && $lignesNonAssociees === []) {
            $lignesNonAssociees[] = [
                'reason' => 'aucune_note_extraite',
                'row' => ['students' => 0, 'subjects' => count($extraction['subjects'])],
            ];
        }

        $import->update([
            'extraction' => $extraction,
            'lignes_non_associees' => $lignesNonAssociees,
        ]);

        DB::transaction(function () use ($import, $notesAcreer, $lignesNonAssociees): void {
            foreach ($notesAcreer as $note) {
                Note::create($note);
            }

            $import->update([
                'statut' => $lignesNonAssociees !== []
                    ? OcrImport::STATUT_A_VERIFIER
                    : ($notesAcreer !== [] ? OcrImport::STATUT_EN_ATTENTE : OcrImport::STATUT_TERMINE),
            ]);
        });

        return redirect()
            ->route('scolarite.notes.importations.show', $import)
            ->with(
                'status',
                count($notesAcreer).' note(s) créée(s) en attente de validation explicite.'
            );
    }

    public function verification(Note $note): View
    {
        $this->authorize('validate', $note);

        return view('scolarite.notes.verification', [
            'note' => $note->load(['eleve', 'enseignement.classe', 'enseignement.matiere', 'ocrImport']),
            'ocrCell' => $note->donnees_ocr['cell'] ?? [],
            'cropDataUri' => $this->cropDataUri($note->donnees_ocr['cell']['cropPng'] ?? null),
        ]);
    }

    public function importation(OcrImport $ocrImport): View
    {
        $ocrImport->load([
            'enseignement.classe',
            'enseignement.matiere',
            'notes.eleve',
        ]);

        return view('scolarite.notes.importation', [
            'import' => $ocrImport,
            'grille' => ReleveOcr::grille($ocrImport),
            'lignesAExaminer' => $this->withoutCrops($ocrImport->lignes_non_associees ?? []),
            'extractionAffichee' => $this->withoutCrops($ocrImport->extraction),
        ]);
    }

    /**
     * Valide le relevé depuis la grille : chaque valeur retenue (lue, confirmée ou corrigée) devient
     * une note validée de l'élève, dans l'enseignement de sa colonne. Les cellules laissées vides ne
     * changent rien : leurs notes OCR restent en attente.
     */
    public function validerImportation(Request $request, OcrImport $ocrImport): RedirectResponse
    {
        $cellules = $request->validate([
            'cellules' => ['required', 'array'],
            'cellules.*' => ['array'],
            'cellules.*.*' => ['nullable', 'string', 'max:10'],
        ])['cellules'];

        $reference = $ocrImport->enseignement()->firstOrFail();
        $eleves = ReleveOcr::elevesParMatricule($reference);
        $enseignements = ReleveOcr::enseignementsParCode($reference);
        $grades = collect($ocrImport->extraction['students'] ?? [])
            ->filter(fn ($student) => is_array($student) && isset($student['id']) && is_scalar($student['id']))
            ->mapWithKeys(fn ($student) => [(string) $student['id'] => (array) ($student['grades'] ?? [])]);

        $aEnregistrer = [];
        $erreurs = [];
        foreach ($cellules as $studentId => $colonnes) {
            $eleve = $eleves->get((string) $studentId);
            foreach ((array) $colonnes as $subjectId => $saisie) {
                $enseignement = $enseignements->get((string) $subjectId);
                if (! $eleve || ! $enseignement || $saisie === null || trim($saisie) === '') {
                    continue;
                }

                $valeur = ReleveOcr::valeur($saisie);
                if ($valeur === null || $valeur < 0 || $valeur > ReleveOcr::BAREME) {
                    $erreurs["cellules.$studentId.$subjectId"] = "« $saisie » n’est pas une note valide (0 à ".ReleveOcr::BAREME.') pour '.trim($eleve->prenom.' '.$eleve->nom).'.';

                    continue;
                }

                $aEnregistrer[] = [$eleve, $enseignement, $valeur, $grades[(string) $studentId][(string) $subjectId] ?? null, (string) $studentId, (string) $subjectId];
            }
        }

        if ($erreurs !== []) {
            return back()->withErrors($erreurs)->withInput();
        }

        DB::transaction(function () use ($ocrImport, $aEnregistrer, $enseignements, $eleves): void {
            foreach ($aEnregistrer as [$eleve, $enseignement, $valeur, $cell, $studentId, $subjectId]) {
                $note = Note::firstOrNew([
                    'ocr_import_id' => $ocrImport->id,
                    'eleve_id' => $eleve->id,
                    'enseignement_id' => $enseignement->id,
                ]);

                $note->fill([
                    'libelle' => $ocrImport->libelle,
                    'valeur' => $valeur,
                    'bareme' => ReleveOcr::BAREME,
                    'date_evaluation' => $ocrImport->date_evaluation,
                    'source' => Note::SOURCE_OCR,
                    'statut' => Note::STATUT_VALIDEE,
                    'fichier_source' => $ocrImport->fichier_source,
                    'validee_par' => auth()->id(),
                    'validee_le' => now(),
                ]);
                if (! $note->exists) {
                    $note->donnees_ocr = ['student_id' => $studentId, 'subject_id' => $subjectId, 'cell' => $cell];
                }
                $note->save();
            }

            // Le lot est terminé quand chaque cellule rattachée (élève de la classe × colonne de la
            // fiche reliée à une matière) a sa note validée.
            $colonnes = collect($ocrImport->extraction['subjects'] ?? [])
                ->filter(fn ($subject) => is_array($subject) && isset($subject['id']) && is_scalar($subject['id'])
                    && $enseignements->has((string) $subject['id']))
                ->count();
            $lignes = collect($ocrImport->extraction['students'] ?? [])
                ->filter(fn ($student) => is_array($student) && isset($student['id']) && is_scalar($student['id'])
                    && $eleves->has((string) $student['id']))
                ->count();
            $attendues = $colonnes * $lignes;
            $validees = $ocrImport->notes()->where('statut', Note::STATUT_VALIDEE)->count();
            $enAttente = $ocrImport->notes()->where('statut', Note::STATUT_EN_ATTENTE)->exists();

            $ocrImport->update([
                'statut' => ! $enAttente && $validees >= $attendues ? OcrImport::STATUT_TERMINE : OcrImport::STATUT_A_VERIFIER,
            ]);
        });

        $total = count($aEnregistrer);

        return redirect()
            ->route('scolarite.notes.importations.show', $ocrImport)
            ->with('status', $total === 0
                ? 'Aucune note à enregistrer : confirmez ou corrigez au moins une cellule.'
                : $total.' note'.($total > 1 ? 's' : '').' validée'.($total > 1 ? 's' : '').' et enregistrée'.($total > 1 ? 's' : '').'.');
    }

    public function valider(ValiderNoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('validate', $note);
        $attributes = $request->validated();

        $note->update([
            ...$attributes,
            'statut' => Note::STATUT_VALIDEE,
            'validee_par' => auth()->id(),
            'validee_le' => now(),
        ]);

        if ($note->ocr_import_id !== null) {
            $import = $note->ocrImport;
            if ($import
                && empty($import->lignes_non_associees)
                && ! $import->notes()->where('statut', Note::STATUT_EN_ATTENTE)->exists()) {
                $import->update(['statut' => OcrImport::STATUT_TERMINE]);
            }
        }

        return redirect()->route('scolarite.notes.index')->with('status', 'Note validée.');
    }

    private function withoutCrops(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $displayValue = [];
        foreach ($value as $key => $item) {
            $displayValue[$key] = $key === 'cropPng'
                ? '[recadrage conservé dans les données du lot]'
                : $this->withoutCrops($item);
        }

        return $displayValue;
    }

    private function isGradeCell(array $cell): bool
    {
        $value = $cell['value'] ?? null;
        if (! is_numeric($value)) {
            return false;
        }

        $tokens = [];
        foreach (['status', 'mark', 'flags'] as $key) {
            $candidate = $cell[$key] ?? null;
            if (is_array($candidate)) {
                $tokens = [...$tokens, ...array_keys($candidate), ...array_values($candidate)];
            } elseif (is_scalar($candidate)) {
                $tokens[] = $candidate;
            }
        }

        $exactMarkers = [
            'abs', 'abst', 'disp', 'na', 'n/a', 'n_a', 'nd', 'n_d', '_', '__',
        ];
        $descriptiveMarkers = [
            'absent', 'absence', 'dispense', 'exempt', 'exemption', 'special',
            'marker', 'not_applicable', 'non_applicable', 'no_grade', 'no_mark',
            'missing', 'blank', 'empty', 'no_value', 'no_score', 'none',
            'non_disponible', 'non_renseigne', 'unreadable', 'invalid', 'error',
            'failed',
        ];

        foreach ($tokens as $token) {
            if (! is_scalar($token)) {
                continue;
            }

            $normalized = strtolower(trim(str_replace(['-', ' '], '_', (string) $token)));
            if (in_array($normalized, $exactMarkers, true)) {
                return false;
            }

            foreach ($descriptiveMarkers as $marker) {
                if (str_contains($normalized, $marker)) {
                    return false;
                }
            }
        }

        return (float) $value >= 0;
    }

    private function cropDataUri(mixed $crop): ?string
    {
        return ReleveOcr::cropDataUri($crop);
    }
}
