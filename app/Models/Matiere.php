<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    protected $table = 'matieres';

    protected $fillable = [
        'code',
        'nom',
        'description',
    ];

    public function enseignements(): HasMany
    {
        return $this->hasMany(Enseignement::class);
    }
}
