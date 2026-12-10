<?php

namespace App\Http\Requests\Scolarite;

use App\Http\Requests\RoleFormRequest;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Validation\Rule;

class TraiterReclamationRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        $reclamation = $this->route('reclamation');

        return $this->hasRole(User::ROLE_SCOLARITE)
            && $reclamation instanceof Reclamation
            && $this->user()->can('traiter', $reclamation);
    }

    public function rules(): array
    {
        return [
            'statut' => ['required', Rule::in([
                Reclamation::STATUT_OUVERTE,
                Reclamation::STATUT_EN_COURS,
                Reclamation::STATUT_RESOLUE,
                Reclamation::STATUT_REJETEE,
            ])],
            'reponse' => ['required_if:statut,resolue,rejetee', 'nullable', 'string', 'max:10000'],
        ];
    }
}
