<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maitre\ReclamationRequest;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReclamationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Reclamation::class);

        return view('maitre.reclamations.index', [
            'reclamations' => auth()->user()->reclamationsSoumises()
                ->with(['eleve', 'traiteePar'])
                ->latest()
                ->paginate(20),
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
