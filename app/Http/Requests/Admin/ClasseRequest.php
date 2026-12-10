<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class ClasseRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'annee_scolaire_id' => ['required', 'integer', 'exists:annees_scolaires,id'],
            'nom' => [
                'required',
                'string',
                'max:80',
                Rule::unique('classes', 'nom')
                    ->where('annee_scolaire_id', $this->input('annee_scolaire_id'))
                    ->ignore($this->routeModelId('classe')),
            ],
            'niveau' => ['required', 'string', 'max:80'],
            'section' => ['nullable', 'string', 'max:40'],
            'capacite' => ['nullable', 'integer', 'min:1', 'max:65535'],
        ];
    }
}
