<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\EncaissementRequest;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Paiement;
use App\Support\DataGrid;
use App\Support\SituationFinanciere;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Frais de scolarité : la situation de chaque élève (plan d'études, payé, reste, retard) et
 * l'encaissement au guichet. Les déclarations des parents se valident dans « Paiements ».
 */
class FraisController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Eleve::class);

        $eleves = DataGrid::paginate(Eleve::with('classe'), $request, [
            'search' => ['nom', 'prenom', 'matricule'],
            'filters' => ['classe' => 'classe_id'],
            'sorts' => ['matricule' => 'matricule', 'eleve' => 'nom', 'classe' => DataGrid::byRelated(Classe::class, 'nom', 'classe_id')],
            'default' => ['matricule', 'asc'],
            'per_page' => 25,
        ]);

        return view('scolarite.frais.index', [
            'eleves' => $eleves,
            'situations' => $eleves->getCollection()->mapWithKeys(fn (Eleve $eleve) => [$eleve->id => SituationFinanciere::pour($eleve)]),
            'filtres' => [
                'classe' => ['label' => 'Toutes les classes', 'options' => Classe::orderBy('nom')->pluck('nom', 'id')->all()],
            ],
        ]);
    }

    public function show(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('scolarite.frais.show', [
            'situation' => SituationFinanciere::pour($eleve->load(['classe', 'parents'])),
            'paiements' => $eleve->paiements()->with(['declarePar', 'validePar'])->latest('date_paiement')->latest('id')->get(),
        ]);
    }

    public function encaisser(Eleve $eleve): View
    {
        $this->authorize('encaisser', Paiement::class);

        return view('scolarite.frais.encaisser', [
            'situation' => SituationFinanciere::pour($eleve),
            'modes' => EncaissementRequest::MODES,
        ]);
    }

    public function enregistrer(EncaissementRequest $request, Eleve $eleve): RedirectResponse
    {
        $this->authorize('encaisser', Paiement::class);

        Paiement::create($request->validated() + [
            'eleve_id' => $eleve->id,
            'declare_par' => auth()->id(),
            'valide_par' => auth()->id(),
            'valide_le' => now(),
            'statut' => Paiement::STATUT_VALIDE,
        ]);

        return redirect()->route('scolarite.frais.show', $eleve)
            ->with('status', SituationFinanciere::montant((float) $request->validated('montant')).' encaissés pour '.$eleve->prenom.' '.$eleve->nom.'.');
    }
}
