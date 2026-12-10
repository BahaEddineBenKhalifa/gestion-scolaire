<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_VALIDE = 'valide';

    public const STATUT_REJETE = 'rejete';

    protected $table = 'paiements';

    protected $fillable = [
        'eleve_id',
        'echeancier_id',
        'declare_par',
        'valide_par',
        'montant',
        'date_paiement',
        'mode',
        'justificatif',
        'statut',
        'valide_le',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_paiement' => 'date',
            'valide_le' => 'datetime',
        ];
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function echeancier(): BelongsTo
    {
        return $this->belongsTo(Echeancier::class);
    }

    public function declarePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declare_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}
