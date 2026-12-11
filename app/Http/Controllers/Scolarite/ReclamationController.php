<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\TraiterReclamationRequest;
use App\Models\Eleve;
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

        return view('scolarite.reclamations.index', [
            'reclamations' => DataGrid::paginate(Reclamation::with(['auteur', 'eleve', 'traiteePar']), $request, [
                'search' => ['sujet', 'auteur.name', 'eleve.nom', 'eleve.prenom'],
                'filters' => ['statut' => 'statut', 'type' => 'type'],
                'sorts' => [
                    'sujet' => 'sujet',
                    'auteur' => DataGrid::byRelated(User::class, 'name', 'auteur_id'),
                    'eleve' => DataGrid::byRelated(Eleve::class, 'nom', 'eleve_id'),
                    'date' => 'created_at',
                    'statut' => 'statut',
                ],
                'default' => ['date', 'desc'],
            ]),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['ouverte' => 'Ouverte', 'en_cours' => 'En cours', 'resolue' => 'Résolue', 'rejetee' => 'Rejetée']],
                'type' => ['label' => 'Tous les auteurs', 'options' => ['parent' => 'Parents', 'maitre' => 'Maîtres']],
            ],
        ]);
    }

    public function show(Reclamation $reclamation): View
    {
        $this->authorize('view', $reclamation);

        return view('scolarite.reclamations.show', [
            'reclamation' => $reclamation->load(['auteur', 'eleve', 'traiteePar']),
        ]);
    }

    public function traiter(
        TraiterReclamationRequest $request,
        Reclamation $reclamation
    ): RedirectResponse {
        $this->authorize('traiter', $reclamation);
        $attributes = $request->validated();
        $attributes['traitee_par'] = auth()->id();
        $attributes['traitee_le'] = now();
        $reclamation->update($attributes);

        return redirect()->route('scolarite.reclamations.index')
            ->with('status', 'Réclamation « '.$reclamation->sujet.' » mise à jour.');
    }
}
