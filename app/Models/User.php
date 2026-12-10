<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_SCOLARITE = 'scolarite';

    public const ROLE_MAITRE = 'maitre';

    public const ROLE_PARENT = 'parent';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function eleves(): BelongsToMany
    {
        return $this->belongsToMany(Eleve::class, 'parent_eleve', 'parent_id', 'eleve_id')
            ->withTimestamps();
    }

    public function enseignements(): HasMany
    {
        return $this->hasMany(Enseignement::class, 'maitre_id');
    }

    public function reclamationsSoumises(): HasMany
    {
        return $this->hasMany(Reclamation::class, 'auteur_id');
    }

    public function reclamationsTraitees(): HasMany
    {
        return $this->hasMany(Reclamation::class, 'traitee_par');
    }

    public function presencesMarquees(): HasMany
    {
        return $this->hasMany(Presence::class, 'marquee_par');
    }

    public function notesValidees(): HasMany
    {
        return $this->hasMany(Note::class, 'validee_par');
    }

    public function paiementsDeclares(): HasMany
    {
        return $this->hasMany(Paiement::class, 'declare_par');
    }

    public function paiementsValides(): HasMany
    {
        return $this->hasMany(Paiement::class, 'valide_par');
    }
}
