<?php

namespace App\Http\Requests\Scolarite;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class EmploiDuTempsRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN, User::ROLE_SCOLARITE);
    }

    public function rules(): array
    {
        $enseignementId = $this->input('enseignement_id');
        $jour = $this->input('jour_semaine');

        return [
            'enseignement_id' => ['required', 'integer', 'exists:enseignements,id'],
            'jour_semaine' => ['required', Rule::in([
                'lundi',
                'mardi',
                'mercredi',
                'jeudi',
                'vendredi',
                'samedi',
                'dimanche',
            ])],
            'heure_debut' => [
                'required',
                'date_format:H:i',
                Rule::unique('emplois_du_temps', 'heure_debut')
                    ->where('enseignement_id', $enseignementId)
                    ->where('jour_semaine', $jour)
                    ->ignore($this->routeModelId('emplois_du_temp')),
            ],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'salle' => ['nullable', 'string', 'max:80'],
        ];
    }
}
