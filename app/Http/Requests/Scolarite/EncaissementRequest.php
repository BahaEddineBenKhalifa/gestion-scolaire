<?php

namespace App\Http\Requests\Scolarite;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

/** Paiement reçu au guichet de la scolarité (espèces, chèque…) : validé dès sa saisie. */
class EncaissementRequest extends RoleFormRequest
{
    public const MODES = ['Espèces', 'Chèque', 'Virement', 'Versement bancaire', 'Carte bancaire'];

    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_SCOLARITE);
    }

    public function rules(): array
    {
        return [
            'montant' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'date_paiement' => ['required', 'date', 'before_or_equal:today'],
            'mode' => ['required', 'string', Rule::in(self::MODES)],
        ];
    }
}
