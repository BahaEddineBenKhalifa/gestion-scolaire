<?php

namespace App\Http\Requests\Scolarite;

use App\Http\Requests\RoleFormRequest;
use App\Models\Note;
use App\Models\User;

class ValiderNoteRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        $note = $this->route('note');

        return $this->hasRole(User::ROLE_SCOLARITE)
            && $note instanceof Note
            && $this->user()->can('validate', $note);
    }

    public function rules(): array
    {
        return [
            'libelle' => ['required', 'string', 'max:120'],
            'valeur' => ['required', 'numeric', 'min:0', 'lte:bareme'],
            'bareme' => ['required', 'numeric', 'gt:0'],
            'date_evaluation' => ['required', 'date'],
        ];
    }
}
