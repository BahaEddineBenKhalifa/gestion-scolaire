<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parent\PaiementRequest;
use App\Models\Echeancier;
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
        $eleveIds = auth()->user()->eleves()->select('eleves.id');

        return view('parent.paiements.index', [
            'paiements' => DataGrid::paginate(Paiement::with(['eleve', 'echeancier'])->whereIn('eleve_id', $eleveIds), $request, [
                'search' => ['mode', 'eleve.nom', 'eleve.prenom'],
                'filters' => ['enfant' => 'eleve_id', 'statut' => 'statut'],
                'sorts' => [
                    'eleve' => DataGrid::byRelated(Eleve::class, 'prenom', 'eleve_id'),
                    'date' => 'date_paiement',
                    'montant' => 'montant',
                    'mode' => 'mode',
                    'statut' => 'statut',
                ],
                'default' => ['date', 'desc'],
            ]),
            'filtres' => [
                'enfant' => ['label' => 'Tous mes enfants', 'options' => auth()->user()->eleves()->orderBy('prenom')->get()
                    ->mapWithKeys(fn ($eleve) => [$eleve->id => $eleve->prenom.' '.$eleve->nom])->all()],
                'statut' => ['label' => 'Tous les statuts', 'options' => ['en_attente' => 'En attente', 'valide' => 'Validé', 'rejete' => 'Rejeté']],
            ],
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
