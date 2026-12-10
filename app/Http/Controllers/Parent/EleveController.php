<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Note;
use App\Models\Presence;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class EleveController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Eleve::class);

        return view('parent.enfants.index', [
            'eleves' => auth()->user()->eleves()->with('classe')->orderBy('nom')->paginate(20),
        ]);
    }

    public function notes(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.enfants.notes', [
            'eleve' => $eleve,
            'notes' => $eleve->notes()
                ->where('statut', Note::STATUT_VALIDEE)
                ->with(['enseignement.matiere'])
                ->latest('date_evaluation')
                ->paginate(30),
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

    public function presences(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return view('parent.enfants.presences', [
            'eleve' => $eleve,
            'presences' => Presence::with('emploiDuTemps.enseignement.matiere')
                ->where('eleve_id', $eleve->id)
                ->latest('date_seance')
                ->paginate(30),
        ]);
    }
}
