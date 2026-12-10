<?php

namespace App\Http\Requests\Maitre;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;

class ReclamationRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_MAITRE);
    }

    public function rules(): array
    {
        return [
            'sujet' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:10000'],
        ];
    }
}
