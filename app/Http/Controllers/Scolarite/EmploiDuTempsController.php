<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\EmploiDuTempsRequest;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EmploiDuTempsController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', EmploiDuTemps::class);

        return view('scolarite.emplois-du-temps.index', [
            'emploisDuTemps' => EmploiDuTemps::with([
                'enseignement.maitre',
                'enseignement.classe',
                'enseignement.matiere',
            ])->orderBy('jour_semaine')->orderBy('heure_debut')->paginate(30),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', EmploiDuTemps::class);

        return view('scolarite.emplois-du-temps.create', [
            'enseignements' => Enseignement::with(['maitre', 'classe', 'matiere'])->get(),
        ]);
    }

    public function store(EmploiDuTempsRequest $request): RedirectResponse
    {
        $this->authorize('create', EmploiDuTemps::class);
        EmploiDuTemps::create($request->validated());

        return redirect()->route('scolarite.emplois-du-temps.index')->with('status', 'Séance ajoutée.');
    }

    public function edit(EmploiDuTemps $emploisDuTemp): View
    {
        $this->authorize('update', $emploisDuTemp);

        return view('scolarite.emplois-du-temps.edit', [
            'emploiDuTemps' => $emploisDuTemp,
            'enseignements' => Enseignement::with(['maitre', 'classe', 'matiere'])->get(),
        ]);
    }

    public function update(
        EmploiDuTempsRequest $request,
        EmploiDuTemps $emploisDuTemp
    ): RedirectResponse {
        $this->authorize('update', $emploisDuTemp);
        $emploisDuTemp->update($request->validated());

        return redirect()->route('scolarite.emplois-du-temps.index')->with('status', 'Séance mise à jour.');
    }

    public function destroy(EmploiDuTemps $emploisDuTemp): RedirectResponse
    {
        $this->authorize('delete', $emploisDuTemp);
        $emploisDuTemp->delete();

        return redirect()->route('scolarite.emplois-du-temps.index')->with('status', 'Séance supprimée.');
    }
}
