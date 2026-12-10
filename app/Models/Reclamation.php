<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamation extends Model
{
    public const STATUT_OUVERTE = 'ouverte';

    public const STATUT_EN_COURS = 'en_cours';

    public const STATUT_RESOLUE = 'resolue';

    public const STATUT_REJETEE = 'rejetee';

    protected $table = 'reclamations';

    protected $fillable = [
        'auteur_id',
        'eleve_id',
        'traitee_par',
        'type',
        'sujet',
        'message',
        'statut',
        'reponse',
        'traitee_le',
    ];

    protected function casts(): array
    {
        return [
            'traitee_le' => 'datetime',
        ];
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function traiteePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traitee_par');
    }
}
