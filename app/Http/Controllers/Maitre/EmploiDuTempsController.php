<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use Illuminate\Contracts\View\View;

class EmploiDuTempsController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', EmploiDuTemps::class);
        $userId = auth()->id();

        return view('maitre.emplois-du-temps.index', [
            'emploisDuTemps' => EmploiDuTemps::with([
                'enseignement.classe',
                'enseignement.matiere',
            ])->whereHas('enseignement', function ($query) use ($userId) {
                $query->where('maitre_id', $userId);
            })->orderBy('jour_semaine')->orderBy('heure_debut')->paginate(30),
        ]);
    }
}
