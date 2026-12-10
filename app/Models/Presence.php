<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presence extends Model
{
    public const STATUT_PRESENT = 'present';

    public const STATUT_ABSENT = 'absent';

    public const STATUT_RETARD = 'retard';

    protected $table = 'presences';

    protected $fillable = [
        'emploi_du_temps_id',
        'eleve_id',
        'marquee_par',
        'date_seance',
        'statut',
        'remarque',
    ];

    protected function casts(): array
    {
        return [
            'date_seance' => 'date',
        ];
    }

    public function emploiDuTemps(): BelongsTo
    {
        return $this->belongsTo(EmploiDuTemps::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function marqueePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marquee_par');
    }
}
