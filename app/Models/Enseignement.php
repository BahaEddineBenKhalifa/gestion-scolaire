<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enseignement extends Model
{
    protected $table = 'enseignements';

    protected $fillable = [
        'maitre_id',
        'classe_id',
        'matiere_id',
    ];

    public function maitre(): BelongsTo
    {
        return $this->belongsTo(User::class, 'maitre_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
