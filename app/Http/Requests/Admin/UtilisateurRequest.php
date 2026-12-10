<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class UtilisateurRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        $userId = $this->routeModelId('utilisateur');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'role' => ['required', Rule::in([
                User::ROLE_ADMIN,
                User::ROLE_SCOLARITE,
                User::ROLE_MAITRE,
                User::ROLE_PARENT,
            ])],
            'is_active' => ['required', 'boolean'],
            'password' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'password_confirmation' => [$this->isMethod('POST') ? 'required' : 'nullable', 'string'],
        ];
    }
}
