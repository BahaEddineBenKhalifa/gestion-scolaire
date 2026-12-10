<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parent\PaiementRequest;
use App\Models\Echeancier;
use App\Models\Eleve;
use App\Models\Paiement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PaiementController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Paiement::class);
        $eleveIds = auth()->user()->eleves()->select('eleves.id');

        return view('parent.paiements.index', [
            'paiements' => Paiement::with(['eleve', 'echeancier'])
                ->whereIn('eleve_id', $eleveIds)
                ->latest('date_paiement')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Paiement::class);

        return view('parent.paiements.create', [
            'eleves' => auth()->user()->eleves()->with('echeanciers')->orderBy('nom')->get(),
        ]);
    }

    public function store(PaiementRequest $request): RedirectResponse
    {
        $this->authorize('create', Paiement::class);
        $attributes = $request->validated();
        $attributes['justificatif'] = $request->file('justificatif')->store(
            'justificatifs-paiement',
            'local'
        );
        $attributes['declare_par'] = auth()->id();
        $attributes['statut'] = Paiement::STATUT_EN_ATTENTE;

        Paiement::create($attributes);

        return redirect()->route('parent.paiements.index')->with('status', 'Paiement déclaré pour validation.');
    }

    public function show(Paiement $paiement): View
    {
        $this->authorize('view', $paiement);

        return view('parent.paiements.show', [
            'paiement' => $paiement->load(['eleve', 'echeancier']),
        ]);
    }

    public function echeancier(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.echeanciers.index', [
            'eleve' => $eleve,
            'echeanciers' => Echeancier::where('eleve_id', $eleve->id)
                ->withSum([
                    'paiements as montant_paye' => fn ($query) => $query
                        ->where('statut', Paiement::STATUT_VALIDE),
                ], 'montant')
                ->with(['paiements' => fn ($query) => $query->latest('date_paiement')])
                ->orderBy('date_echeance')
                ->get(),
        ]);
    }
}
