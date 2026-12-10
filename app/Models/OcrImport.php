<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OcrImport extends Model
{
    public const STATUT_EN_COURS = 'en_cours';

    public const STATUT_A_VERIFIER = 'a_verifier';

    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_ECHEC = 'echec';

    public const STATUT_TERMINE = 'termine';

    protected $fillable = [
        'enseignement_id',
        'importe_par',
        'request_id',
        'fichier_source',
        'libelle',
        'date_evaluation',
        'statut',
        'extraction',
        'lignes_non_associees',
        'erreur',
    ];

    protected function casts(): array
    {
        return [
            'date_evaluation' => 'date',
            'extraction' => 'array',
            'lignes_non_associees' => 'array',
            'erreur' => 'array',
        ];
    }

    public function enseignement(): BelongsTo
    {
        return $this->belongsTo(Enseignement::class);
    }

    public function importePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'importe_par');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
