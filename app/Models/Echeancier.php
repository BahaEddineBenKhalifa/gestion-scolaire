<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Echeancier extends Model
{
    protected $table = 'echeanciers';

    protected $fillable = [
        'eleve_id',
        'annee_scolaire_id',
        'libelle',
        'montant_du',
        'date_echeance',
    ];

    protected function casts(): array
    {
        return [
            'montant_du' => 'decimal:2',
            'date_echeance' => 'date',
        ];
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}
