<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Support\Agenda;
use Illuminate\Contracts\View\View;

class EmploiDuTempsController extends Controller
{
    /** La semaine du maître en agenda ; une séance s'ouvre sur l'appel de la classe. */
    public function index(): View
    {
        $this->authorize('viewAny', EmploiDuTemps::class);

        $seances = EmploiDuTemps::with(['enseignement.classe', 'enseignement.matiere', 'enseignement.maitre'])
            ->whereHas('enseignement', fn ($query) => $query->where('maitre_id', auth()->id()))
            ->get();

        return view('maitre.emplois-du-temps.index', [
            'agenda' => Agenda::semaine($seances, 'maitre'),
        ]);
    }
}
