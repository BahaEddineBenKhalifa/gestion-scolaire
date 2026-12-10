<?php

namespace App\Http\Requests\Parent;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class PaiementRequest extends RoleFormRequest
{
    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_PARENT);
    }

    public function rules(): array
    {
        $eleveId = $this->input('eleve_id');

        return [
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('parent_eleve', 'eleve_id')->where('parent_id', $this->user()->id),
            ],
            'echeancier_id' => [
                'nullable',
                'integer',
                Rule::exists('echeanciers', 'id')->where('eleve_id', $eleveId),
            ],
            'montant' => ['required', 'numeric', 'gt:0'],
            'date_paiement' => ['required', 'date', 'before_or_equal:today'],
            'mode' => ['required', 'string', 'max:50'],
            'justificatif' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }
}
