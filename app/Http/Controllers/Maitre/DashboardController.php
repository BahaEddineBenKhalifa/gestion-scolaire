<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Note;
use App\Models\Presence;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        return view('maitre.dashboard', [
            'enseignements' => auth()->user()->enseignements()
                ->with(['classe', 'matiere'])
                ->get(),
            'seancesAujourdhui' => EmploiDuTemps::whereHas('enseignement', function ($query) use ($userId) {
                $query->where('maitre_id', $userId);
            })->where('jour_semaine', mb_strtolower(now()->locale('fr')->dayName))->orderBy('heure_debut')->get(),
            'notesEnAttente' => Note::whereHas('enseignement', function ($query) use ($userId) {
                $query->where('maitre_id', $userId);
            })->where('statut', Note::STATUT_EN_ATTENTE)->count(),
            'presencesAujourdhui' => Presence::whereHas('emploiDuTemps.enseignement', function ($query) use ($userId) {
                $query->where('maitre_id', $userId);
            })->whereDate('date_seance', today())->count(),
        ]);
    }
}
