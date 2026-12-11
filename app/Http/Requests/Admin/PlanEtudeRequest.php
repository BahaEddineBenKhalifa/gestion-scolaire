<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\RoleFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PlanEtudeRequest extends RoleFormRequest
{
    /** Lignes de tranches proposées par le formulaire ; les lignes vides sont ignorées. */
    public const LIGNES = 6;

    public function authorize(): bool
    {
        return $this->hasRole(User::ROLE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'annee_scolaire_id' => ['required', 'integer', 'exists:annees_scolaires,id'],
            'niveau' => [
                'required',
                'string',
                'max:80',
                Rule::unique('plans_etudes', 'niveau')
                    ->where('annee_scolaire_id', $this->input('annee_scolaire_id'))
                    ->ignore($this->routeModelId('plan', 'plans_etude')),
            ],
            'libelle' => ['required', 'string', 'max:120'],
            'tranches' => ['required', 'array', 'max:'.self::LIGNES],
            'tranches.*.libelle' => ['nullable', 'string', 'max:80', 'required_with:tranches.*.montant,tranches.*.date_echeance'],
            'tranches.*.montant' => ['nullable', 'numeric', 'gt:0', 'max:99999999', 'required_with:tranches.*.libelle,tranches.*.date_echeance'],
            'tranches.*.date_echeance' => ['nullable', 'date', 'required_with:tranches.*.libelle,tranches.*.montant'],
        ];
    }

    public function attributes(): array
    {
        return [
            'niveau' => 'niveau',
            'tranches.*.libelle' => 'libellé de la tranche',
            'tranches.*.montant' => 'montant de la tranche',
            'tranches.*.date_echeance' => 'échéance de la tranche',
        ];
    }

    public function messages(): array
    {
        return ['niveau.unique' => 'Un plan d’études existe déjà pour ce niveau cette année.'];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->tranchesRemplies() === []) {
                $validator->errors()->add('tranches', 'Ajoutez au moins une tranche.');
            }
        }];
    }

    /** @return list<array{libelle: string, montant: string, date_echeance: string}> */
    public function tranchesRemplies(): array
    {
        return array_values(array_filter(
            (array) $this->input('tranches', []),
            fn ($ligne) => is_array($ligne) && filled($ligne['libelle'] ?? null) && filled($ligne['montant'] ?? null) && filled($ligne['date_echeance'] ?? null),
        ));
    }
}
