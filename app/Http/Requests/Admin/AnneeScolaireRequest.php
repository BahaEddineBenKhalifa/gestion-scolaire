<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class AnneeScolaireRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'libelle' => [
                'required',
                'string',
                'max:32',
                Rule::unique('annees_scolaires', 'libelle')->ignore(
                    $this->routeModelId('annees_scolaire', 'annees-scolaire')
                ),
            ],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
            'est_active' => ['required', 'boolean'],
        ];
    }
}
