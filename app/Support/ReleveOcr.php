<?php

namespace App\Support;

use App\Models\Enseignement;
use App\Models\Note;
use App\Models\OcrImport;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Rapprochement d'un relevé OCR avec la base, et sa mise en forme pour la grille de vérification.
 *
 * Un relevé couvre une classe et un enseignant, sur plusieurs matières (une colonne par matière).
 * L'enseignement choisi à l'import fixe la classe et l'enseignant ; chaque colonne est rattachée à
 * l'enseignement de cet enseignant, dans cette classe, dont la matière a pour code l'identifiant
 * imprimé sur la fiche. Chaque ligne est rattachée à l'élève de la classe dont le matricule est
 * l'identifiant de la fiche.
 */
final class ReleveOcr
{
    public const BAREME = 20;

    /**
     * Une cellule « à confirmer » est montrée « concordante » (vert doux) si sa confiance atteint ce
     * seuil et que sa valeur tombe sur un quart de point (toutes les notes réelles le font) : 4,06
     * reste donc en jaune même lue avec assurance. Pure présentation : la lecture OCR n'est pas modifiée.
     */
    public const SEUIL_CONCORDANCE = 0.20;

    /** Colonnes de la fiche reconnues : code matière → enseignement. */
    public static function enseignementsParCode(Enseignement $reference): Collection
    {
        return Enseignement::with('matiere')
            ->where('classe_id', $reference->classe_id)
            ->where('maitre_id', $reference->maitre_id)
            ->get()
            ->filter(fn (Enseignement $enseignement) => $enseignement->matiere !== null)
            ->keyBy(fn (Enseignement $enseignement) => (string) $enseignement->matiere->code);
    }

    /** Lignes de la fiche reconnues : matricule → élève de la classe. */
    public static function elevesParMatricule(Enseignement $reference): Collection
    {
        return $reference->classe()->firstOrFail()->eleves()->get()
            ->keyBy(fn ($eleve) => (string) $eleve->matricule);
    }

    /** Valeur saisie (« 12,75 » ou « 12.75 ») → nombre, ou null si vide ou invalide. */
    public static function valeur(mixed $saisie): ?float
    {
        if (! is_scalar($saisie)) {
            return null;
        }

        $texte = str_replace([',', ' '], ['.', ''], trim((string) $saisie));

        return is_numeric($texte) ? round((float) $texte, 2) : null;
    }

    /**
     * Tout ce qu'il faut à la grille : en-tête de la fiche, colonnes, lignes et cellules, avec pour
     * chacune la lecture OCR, le recadrage et la note déjà enregistrée s'il y en a une.
     */
    public static function grille(OcrImport $import): ?array
    {
        $extraction = $import->extraction;
        if (! is_array($extraction) || ! isset($extraction['students']) || ! is_array($extraction['students'])) {
            return null;
        }

        $reference = $import->enseignement()->with(['classe', 'maitre'])->firstOrFail();
        $enseignements = self::enseignementsParCode($reference);
        $eleves = self::elevesParMatricule($reference);
        $notes = $import->notes()->get()->keyBy(fn (Note $note) => $note->eleve_id.':'.$note->enseignement_id);

        $sheet = is_array($extraction['sheet'] ?? null) ? $extraction['sheet'] : [];
        $teacherId = isset($sheet['teacher']['id']) && is_scalar($sheet['teacher']['id']) ? (string) $sheet['teacher']['id'] : null;
        $enseignantFiche = $teacherId !== null && ctype_digit($teacherId) ? User::find((int) $teacherId) : null;

        $colonnes = collect($extraction['subjects'] ?? [])
            ->filter(fn ($subject) => is_array($subject) && isset($subject['id']) && is_scalar($subject['id']))
            ->map(function (array $subject) use ($enseignements) {
                $enseignement = $enseignements->get((string) $subject['id']);

                return [
                    'id' => (string) $subject['id'],
                    'label' => (string) ($subject['label'] ?? ''),
                    'idValid' => (bool) ($subject['idValid'] ?? true),
                    'idConfidence' => $subject['idConfidence'] ?? null,
                    'matiere' => $enseignement?->matiere?->nom,
                    'enseignementId' => $enseignement?->id,
                ];
            })->values();

        $lignes = collect($extraction['students'])
            ->filter(fn ($student) => is_array($student))
            ->map(function (array $student) use ($colonnes, $eleves, $notes) {
                $studentId = isset($student['id']) && is_scalar($student['id']) ? (string) $student['id'] : null;
                $eleve = $studentId !== null ? $eleves->get($studentId) : null;

                $cellules = [];
                foreach ($colonnes as $colonne) {
                    $cell = $student['grades'][$colonne['id']] ?? null;
                    $note = $eleve && $colonne['enseignementId'] ? $notes->get($eleve->id.':'.$colonne['enseignementId']) : null;
                    $cellules[$colonne['id']] = self::cellule(is_array($cell) ? $cell : null, $note);
                }

                return [
                    'id' => $studentId,
                    'name' => (string) ($student['name'] ?? ''),
                    'nameConfidence' => $student['nameConfidence'] ?? null,
                    'idValid' => (bool) ($student['idValid'] ?? true),
                    'idConfidence' => $student['idConfidence'] ?? null,
                    'page' => $student['page'] ?? 1,
                    'eleve' => $eleve ? ['id' => $eleve->id, 'nom' => trim($eleve->prenom.' '.$eleve->nom)] : null,
                    'cellules' => $cellules,
                ];
            })->values();

        $summary = is_array($extraction['summary'] ?? null) ? $extraction['summary'] : [];
        $niveaux = ['concordant' => 0, 'confirm' => 0, 'check' => 0];
        foreach ($lignes as $ligne) {
            foreach ($ligne['cellules'] as $cellule) {
                if (isset($niveaux[$cellule['level'] ?? ''])) {
                    $niveaux[$cellule['level']]++;
                }
            }
        }

        return [
            'fiche' => [
                'classe' => $sheet['className'] ?? null,
                'annee' => $sheet['schoolYear'] ?? null,
                'domaine' => is_array($sheet['domain'] ?? null) ? [
                    'id' => $sheet['domain']['id'] ?? null,
                    'label' => $sheet['domain']['label'] ?? null,
                ] : null,
                'enseignant' => [
                    'id' => $teacherId,
                    'confidence' => $sheet['teacher']['idConfidence'] ?? null,
                    'nom' => $enseignantFiche?->name,
                    'correspond' => $teacherId !== null && (string) $reference->maitre_id === $teacherId,
                ],
                'dureeMs' => $extraction['timingsMs']['total'] ?? null,
                'moteur' => $extraction['engine'] ?? null,
                'version' => $extraction['pipelineVersion'] ?? null,
            ],
            'base' => [
                'classe' => $reference->classe?->nom,
                'enseignant' => $reference->maitre?->name,
            ],
            'compteurs' => [
                'cellules' => (int) ($summary['cells'] ?? 0),
                'ok' => (int) ($summary['ok'] ?? 0),
                'concordant' => $niveaux['concordant'],
                'confirm' => $niveaux['confirm'],
                'check' => $niveaux['check'],
                'error' => (int) ($summary['error'] ?? 0),
                'empty' => (int) ($summary['empty'] ?? 0),
                'eleves' => $lignes->count(),
                'elevesReconnus' => $lignes->whereNotNull('eleve')->count(),
                'colonnesReconnues' => $colonnes->whereNotNull('enseignementId')->count(),
            ],
            'colonnes' => $colonnes->all(),
            'lignes' => $lignes->all(),
            'issues' => collect($extraction['issues'] ?? [])->filter(fn ($issue) => is_array($issue))->values()->all(),
        ];
    }

    public static function concordante(?float $value, mixed $confidence): bool
    {
        return $value !== null && $value >= 0 && $value <= self::BAREME
            && is_numeric($confidence) && (float) $confidence >= self::SEUIL_CONCORDANCE
            && abs($value * 4 - round($value * 4)) < 0.001;
    }

    private static function cellule(?array $cell, ?Note $note): array
    {
        if ($cell === null) {
            return ['status' => 'empty', 'level' => null, 'value' => null, 'flags' => ['column_missing'], 'note' => self::noteResume($note)];
        }

        $status = (string) ($cell['status'] ?? 'review');
        $level = $cell['reviewLevel'] ?? null;
        $value = is_numeric($cell['value'] ?? null) ? (float) $cell['value'] : null;
        if ($status === 'review' && $level === 'confirm' && self::concordante($value, $cell['confidence'] ?? null)) {
            $level = 'concordant';
        }

        return [
            'status' => $status,
            'level' => $level,
            'value' => $value,
            'mark' => $cell['mark'] ?? null,
            'raw' => $cell['raw'] ?? null,
            'confidence' => is_numeric($cell['confidence'] ?? null) ? (float) $cell['confidence'] : null,
            'flags' => array_values(array_filter((array) ($cell['flags'] ?? []), 'is_string')),
            'decision' => $cell['decision'] ?? null,
            'candidates' => collect($cell['candidates'] ?? [])
                ->filter(fn ($candidate) => is_array($candidate) && is_numeric($candidate['value'] ?? null))
                ->map(fn ($candidate) => [
                    'value' => (float) $candidate['value'],
                    'suggested' => (bool) ($candidate['suggested'] ?? false),
                    'sources' => array_values((array) ($candidate['sources'] ?? [])),
                ])->values()->all(),
            'readings' => collect($cell['readings'] ?? [])
                ->filter(fn ($reading) => is_array($reading))
                ->map(fn ($reading) => [
                    'engine' => (string) ($reading['engine'] ?? ''),
                    'text' => (string) ($reading['text'] ?? ''),
                    'confidence' => is_numeric($reading['confidence'] ?? null) ? (float) $reading['confidence'] : null,
                    'role' => (string) ($reading['role'] ?? 'reader'),
                ])->values()->all(),
            'crop' => self::cropDataUri($cell['cropPng'] ?? null),
            'note' => self::noteResume($note),
        ];
    }

    private static function noteResume(?Note $note): ?array
    {
        return $note ? ['id' => $note->id, 'valeur' => (float) $note->valeur, 'statut' => $note->statut] : null;
    }

    public static function cropDataUri(mixed $crop): ?string
    {
        if (! is_string($crop) || trim($crop) === '') {
            return null;
        }

        $encoded = str_starts_with($crop, 'data:image/png;base64,')
            ? substr($crop, strlen('data:image/png;base64,'))
            : $crop;
        $binary = base64_decode($encoded, true);

        return $binary !== false && str_starts_with($binary, "\x89PNG\r\n\x1a\n")
            ? 'data:image/png;base64,'.base64_encode($binary)
            : null;
    }
}
