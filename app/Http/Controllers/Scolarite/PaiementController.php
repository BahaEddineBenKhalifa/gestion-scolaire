<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Paiement;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Paiement::class);

        return view('scolarite.paiements.index', [
            'paiements' => DataGrid::paginate(Paiement::with(['eleve', 'echeancier', 'declarePar']), $request, [
                'search' => ['eleve.nom', 'eleve.prenom', 'eleve.matricule', 'mode'],
                'filters' => ['statut' => 'statut'],
                'sorts' => [
                    'eleve' => DataGrid::byRelated(Eleve::class, 'nom', 'eleve_id'),
                    'date' => 'date_paiement',
                    'montant' => 'montant',
                    'mode' => 'mode',
                    'statut' => 'statut',
                    'recent' => 'created_at',
                ],
                'default' => ['recent', 'desc'],
            ]),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['en_attente' => 'En attente', 'valide' => 'Validé', 'rejete' => 'Rejeté']],
            ],
        ]);
    }

    public function show(Paiement $paiement): View
    {
        $this->authorize('view', $paiement);

        return view('scolarite.paiements.show', [
            'paiement' => $paiement->load(['eleve', 'echeancier', 'declarePar', 'validePar']),
        ]);
    }

    public function valider(Paiement $paiement): RedirectResponse
    {
        $this->authorize('validate', $paiement);
        $paiement->update([
            'statut' => Paiement::STATUT_VALIDE,
            'valide_par' => auth()->id(),
            'valide_le' => now(),
        ]);

        return redirect()->route('scolarite.paiements.index')->with('status', 'Paiement validé.');
    }

    public function rejeter(Paiement $paiement): RedirectResponse
    {
        $this->authorize('reject', $paiement);
        $paiement->update([
            'statut' => Paiement::STATUT_REJETE,
            'valide_par' => auth()->id(),
            'valide_le' => now(),
        ]);

        return redirect()->route('scolarite.paiements.index')->with('status', 'Paiement rejeté.');
    }
}
