<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    public const SOURCE_MANUELLE = 'manuelle';

    public const SOURCE_OCR = 'ocr';

    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_VALIDEE = 'validee';

    protected $table = 'notes';

    protected $fillable = [
        'enseignement_id',
        'ocr_import_id',
        'eleve_id',
        'libelle',
        'valeur',
        'bareme',
        'date_evaluation',
        'source',
        'statut',
        'fichier_source',
        'donnees_ocr',
        'validee_par',
        'validee_le',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'decimal:2',
            'bareme' => 'decimal:2',
            'date_evaluation' => 'date',
            'donnees_ocr' => 'array',
            'validee_le' => 'datetime',
        ];
    }

    public function enseignement(): BelongsTo
    {
        return $this->belongsTo(Enseignement::class);
    }

    public function ocrImport(): BelongsTo
    {
        return $this->belongsTo(OcrImport::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function valideePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validee_par');
    }
}
