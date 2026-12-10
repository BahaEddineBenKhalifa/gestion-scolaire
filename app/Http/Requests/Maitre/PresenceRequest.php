<?php

namespace App\Http\Requests\Maitre;

use App\Http\Requests\RoleFormRequest;
use App\Models\EmploiDuTemps;
use App\Models\Presence;
use App\Models\User;
use Illuminate\Validation\Rule;

class PresenceRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        $emploiDuTemps = $this->route('emploiDuTemps');

        return $this->hasRole(User::ROLE_MAITRE)
            && $emploiDuTemps instanceof EmploiDuTemps
            && $this->user()->can('create', [Presence::class, $emploiDuTemps]);
    }

    public function rules(): array
    {
        $emploiDuTemps = $this->route('emploiDuTemps');
        $classeId = $emploiDuTemps instanceof EmploiDuTemps
            ? $emploiDuTemps->enseignement->classe_id
            : 0;

        return [
            'date_seance' => ['required', 'date'],
            'presences' => ['required', 'array', 'min:1'],
            'presences.*.eleve_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('eleves', 'id')->where('classe_id', $classeId),
            ],
            'presences.*.statut' => ['required', Rule::in([
                Presence::STATUT_PRESENT,
                Presence::STATUT_ABSENT,
                Presence::STATUT_RETARD,
            ])],
            'presences.*.remarque' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
