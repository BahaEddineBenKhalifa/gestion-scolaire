<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', EmploiDuTemps::class);
        $userId = auth()->id();

        $query = EmploiDuTemps::with([
            'enseignement.classe',
            'enseignement.matiere',
        ])->whereHas('enseignement', function ($query) use ($userId) {
            $query->where('maitre_id', $userId);
        });

        return view('maitre.emplois-du-temps.index', [
            'emploisDuTemps' => DataGrid::paginate($query, $request, [
                'search' => ['salle', 'enseignement.classe.nom', 'enseignement.matiere.nom'],
                'filters' => ['jour' => 'jour_semaine'],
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
            ],
        ]);
    }
}
