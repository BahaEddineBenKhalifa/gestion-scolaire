<?php

namespace App\Http\Requests\Maitre;

use App\Http\Requests\RoleFormRequest;
use App\Models\Enseignement;
use App\Models\Note;
use App\Models\User;
use Illuminate\Validation\Rule;

class NoteRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        if (! $this->hasRole(User::ROLE_MAITRE)) {
            return false;
        }

        if ($this->isMethod('POST')) {
            return $this->user()->enseignements()->whereKey($this->input('enseignement_id'))->exists();
        }

        $note = $this->route('note');

        return $note instanceof Note && $this->user()->can('update', $note);
    }

    public function rules(): array
    {
        $rules = [
            'libelle' => ['required', 'string', 'max:120'],
            'valeur' => ['required', 'numeric', 'min:0', 'lte:bareme'],
            'bareme' => ['required', 'numeric', 'gt:0'],
            'date_evaluation' => ['required', 'date'],
        ];

        if ($this->isMethod('POST')) {
            $enseignementId = $this->input('enseignement_id');
            $classeId = Enseignement::query()
                ->whereKey($enseignementId)
                ->where('maitre_id', $this->user()->id)
                ->value('classe_id') ?? 0;

            return [
                'enseignement_id' => [
                    'required',
                    'integer',
                    Rule::exists('enseignements', 'id')->where('maitre_id', $this->user()->id),
                ],
                'eleve_id' => [
                    'required',
                    'integer',
                    Rule::exists('eleves', 'id')->where('classe_id', $classeId),
                ],
                ...$rules,
            ];
        }

        return $rules;
    }
}
