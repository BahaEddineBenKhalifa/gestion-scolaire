<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PaiementController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Paiement::class);

        return view('scolarite.paiements.index', [
            'paiements' => Paiement::with(['eleve', 'echeancier', 'declarePar'])
                ->latest()
                ->paginate(20),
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
