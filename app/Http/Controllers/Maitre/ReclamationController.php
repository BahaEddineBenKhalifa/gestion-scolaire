<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maitre\ReclamationRequest;
use App\Models\Reclamation;
use App\Models\User;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Reclamation::class);

        return view('maitre.reclamations.index', [
            'reclamations' => DataGrid::paginate(auth()->user()->reclamationsSoumises()->with(['eleve', 'traiteePar']), $request, [
                'search' => ['sujet', 'eleve.nom', 'eleve.prenom'],
                'filters' => ['statut' => 'statut'],
                'sorts' => ['sujet' => 'sujet', 'date' => 'created_at', 'statut' => 'statut'],
                'default' => ['date', 'desc'],
            ]),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['ouverte' => 'Ouverte', 'en_cours' => 'En cours', 'resolue' => 'Résolue', 'rejetee' => 'Rejetée']],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Reclamation::class);

        return view('maitre.reclamations.create');
    }

    public function store(ReclamationRequest $request): RedirectResponse
    {
        $this->authorize('create', Reclamation::class);
        Reclamation::create([
            ...$request->validated(),
            'auteur_id' => auth()->id(),
            'type' => User::ROLE_MAITRE,
            'statut' => Reclamation::STATUT_OUVERTE,
        ]);

        return redirect()->route('maitre.reclamations.index')->with('status', 'Réclamation envoyée.');
    }

    public function show(Reclamation $reclamation): View
    {
        $this->authorize('view', $reclamation);

        return view('maitre.reclamations.show', [
            'reclamation' => $reclamation->load('traiteePar'),
        ]);
    }
}
