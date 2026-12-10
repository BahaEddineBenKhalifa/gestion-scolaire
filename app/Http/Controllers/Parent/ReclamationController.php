<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parent\ReclamationRequest;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReclamationController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Reclamation::class);

        return view('parent.reclamations.index', [
            'reclamations' => auth()->user()->reclamationsSoumises()
                ->with(['eleve', 'traiteePar'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Reclamation::class);

        return view('parent.reclamations.create', [
            'eleves' => auth()->user()->eleves()->orderBy('nom')->get(),
        ]);
    }

    public function store(ReclamationRequest $request): RedirectResponse
    {
        $this->authorize('create', Reclamation::class);
        Reclamation::create([
            ...$request->validated(),
            'auteur_id' => auth()->id(),
            'type' => User::ROLE_PARENT,
            'statut' => Reclamation::STATUT_OUVERTE,
        ]);

        return redirect()->route('parent.reclamations.index')->with('status', 'Réclamation envoyée.');
    }

    public function show(Reclamation $reclamation): View
    {
        $this->authorize('view', $reclamation);

        return view('parent.reclamations.show', [
            'reclamation' => $reclamation->load('eleve', 'traiteePar'),
        ]);
    }
}
