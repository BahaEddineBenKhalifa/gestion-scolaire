<?php

namespace App\Http\Requests\Scolarite;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;

class ImporterNotesRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_SCOLARITE);
    }

    public function rules(): array
    {
        return [
            'fichier' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'enseignement_id' => ['required', 'integer', 'exists:enseignements,id'],
            'libelle' => ['required', 'string', 'max:120'],
            'date_evaluation' => ['required', 'date'],
        ];
    }
}
