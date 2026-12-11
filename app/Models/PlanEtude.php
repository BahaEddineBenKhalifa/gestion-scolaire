<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Frais de scolarité d'un niveau pour une année scolaire, découpés en tranches. */
class PlanEtude extends Model
{
    protected $table = 'plans_etudes';

    protected $fillable = [
        'annee_scolaire_id',
        'niveau',
        'libelle',
    ];

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function tranches(): HasMany
    {
        return $this->hasMany(PlanTranche::class)->orderBy('date_echeance')->orderBy('id');
    }

    /** Élèves concernés : ceux des classes de ce niveau, cette année. */
    public function eleves()
    {
        return Eleve::whereHas('classe', fn ($query) => $query
            ->where('annee_scolaire_id', $this->annee_scolaire_id)
            ->where('niveau', $this->niveau));
    }

    public function montantTotal(): float
    {
        return (float) $this->tranches->sum('montant');
    }

    public static function pourEleve(Eleve $eleve): ?self
    {
        $classe = $eleve->classe;

        return $classe === null ? null : self::with('tranches')
            ->where('annee_scolaire_id', $classe->annee_scolaire_id)
            ->where('niveau', $classe->niveau)
            ->first();
    }
}
