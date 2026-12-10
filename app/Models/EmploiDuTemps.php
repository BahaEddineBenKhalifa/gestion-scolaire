<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmploiDuTemps extends Model
{
    protected $table = 'emplois_du_temps';

    protected $fillable = [
        'enseignement_id',
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'salle',
    ];

    public function enseignement(): BelongsTo
    {
        return $this->belongsTo(Enseignement::class);
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }
}
