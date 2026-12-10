<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Note;
use App\Models\Presence;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Eleve::class);

        return view('parent.enfants.index', [
            'eleves' => auth()->user()->eleves()->with('classe')->orderBy('nom')->paginate(20),
        ]);
    }

    public function notes(Request $request, Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.enfants.notes', [
            'eleve' => $eleve,
            'notes' => DataGrid::paginate($eleve->notes()->where('statut', Note::STATUT_VALIDEE)->with(['enseignement.matiere']), $request, [
                'search' => ['libelle', 'enseignement.matiere.nom'],
                'sorts' => ['evaluation' => 'libelle', 'date' => 'date_evaluation', 'note' => 'valeur'],
                'default' => ['date', 'desc'],
                'per_page' => 30,
            ]),
        ]);
    }

    public function emploiDuTemps(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.enfants.emploi-du-temps', [
            'eleve' => $eleve,
            'emploisDuTemps' => EmploiDuTemps::with([
                'enseignement.maitre',
                'enseignement.matiere',
                'enseignement.classe',
            ])->whereHas('enseignement', function (Builder $query) use ($eleve) {
                $query->where('classe_id', $eleve->classe_id);
            })->orderBy('jour_semaine')->orderBy('heure_debut')->get(),
        ]);
    }

    public function presences(Request $request, Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.enfants.presences', [
            'eleve' => $eleve,
            'presences' => DataGrid::paginate(Presence::with('emploiDuTemps.enseignement.matiere')->where('eleve_id', $eleve->id), $request, [
                'filters' => ['statut' => 'statut'],
                'sorts' => ['date' => 'date_seance', 'statut' => 'statut'],
                'default' => ['date', 'desc'],
                'per_page' => 30,
            ]),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['present' => 'Présent', 'absent' => 'Absent', 'retard' => 'En retard']],
            ],
        ]);
    }
}
