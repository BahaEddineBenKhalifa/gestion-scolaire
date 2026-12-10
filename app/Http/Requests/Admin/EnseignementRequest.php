<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class EnseignementRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'maitre_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_MAITRE),
            ],
            'classe_id' => ['required', 'integer', 'exists:classes,id'],
            'matiere_id' => ['required', 'integer', 'exists:matieres,id'],
        ];
    }
}
