<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class EleveRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'matricule' => [
                'required',
                'string',
                'max:64',
                Rule::unique('eleves', 'matricule')->ignore($this->routeModelId('eleve')),
            ],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'classe_id' => ['required', 'integer', 'exists:classes,id'],
            'is_active' => ['required', 'boolean'],
            'parent_ids' => ['sometimes', 'array'],
            'parent_ids.*' => [
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_PARENT),
            ],
        ];
    }
}
