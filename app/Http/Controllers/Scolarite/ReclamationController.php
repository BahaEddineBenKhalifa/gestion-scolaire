<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\TraiterReclamationRequest;
use App\Models\Reclamation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReclamationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Reclamation::class);

        return view('scolarite.reclamations.index', [
            'reclamations' => Reclamation::with(['auteur', 'eleve', 'traiteePar'])
                ->latest()
                ->paginate(20),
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

        return redirect()->route('scolarite.reclamations.show', $reclamation)
            ->with('status', 'Réclamation mise à jour.');
    }
}
