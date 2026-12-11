<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanTranche extends Model
{
    protected $table = 'plan_tranches';

    protected $fillable = [
        'plan_etude_id',
        'libelle',
        'montant',
        'date_echeance',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_echeance' => 'date',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanEtude::class, 'plan_etude_id');
    }
}
