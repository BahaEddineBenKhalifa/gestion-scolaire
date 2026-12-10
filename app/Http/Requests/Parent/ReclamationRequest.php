<?php

namespace App\Http\Requests\Parent;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class ReclamationRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        if (! $this->hasRole(User::ROLE_PARENT)) {
            return false;
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'eleve_id' => [
                'nullable',
                'integer',
                Rule::exists('parent_eleve', 'eleve_id')->where('parent_id', $this->user()->id),
            ],
            'sujet' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:10000'],
        ];
    }
}
