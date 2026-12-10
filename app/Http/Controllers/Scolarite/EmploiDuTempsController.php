<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Http\Requests\Scolarite\EmploiDuTempsRequest;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', EmploiDuTemps::class);

        return view('scolarite.emplois-du-temps.index', [
            'emploisDuTemps' => DataGrid::paginate(EmploiDuTemps::with([
                'enseignement.maitre',
                'enseignement.classe',
                'enseignement.matiere',
            ]), $request, [
                'search' => ['salle', 'enseignement.classe.nom', 'enseignement.matiere.nom', 'enseignement.maitre.name'],
                'filters' => [
                    'jour' => 'jour_semaine',
                    'classe' => fn ($query, $value) => $query->whereHas('enseignement', fn ($q) => $q->where('classe_id', $value)),
                ],
                'sorts' => [
                    'jour' => fn ($query, $dir) => $query->orderByRaw(DataGrid::weekdayOrder($query->qualifyColumn('jour_semaine')).' '.$dir)->orderBy($query->qualifyColumn('heure_debut'), $dir),
                    'horaire' => 'heure_debut',
                    'salle' => 'salle',
                ],
                'default' => ['jour', 'asc'],
                'per_page' => 30,
            ]),
            'filtres' => [
                'jour' => ['label' => 'Tous les jours', 'options' => ['lundi' => 'Lundi', 'mardi' => 'Mardi', 'mercredi' => 'Mercredi', 'jeudi' => 'Jeudi', 'vendredi' => 'Vendredi', 'samedi' => 'Samedi', 'dimanche' => 'Dimanche']],
                'classe' => ['label' => 'Toutes les classes', 'options' => Classe::orderBy('nom')->pluck('nom', 'id')->all()],
            ],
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
