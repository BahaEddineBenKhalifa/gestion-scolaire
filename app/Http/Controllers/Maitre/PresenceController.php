<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maitre\PresenceRequest;
use App\Models\EmploiDuTemps;
use App\Models\Presence;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Presence::class);
        $userId = auth()->id();

        return view('maitre.presences.index', [
            'presences' => Presence::with(['eleve', 'emploiDuTemps.enseignement.classe'])
                ->whereHas('emploiDuTemps.enseignement', function ($query) use ($userId) {
                    $query->where('maitre_id', $userId);
                })->latest('date_seance')->paginate(30),
        ]);
    }

    public function create(EmploiDuTemps $emploiDuTemps): View
    {
        $this->authorize('create', [Presence::class, $emploiDuTemps]);

        return view('maitre.presences.create', [
            'emploiDuTemps' => $emploiDuTemps->load('enseignement.classe'),
            'eleves' => $emploiDuTemps->enseignement->classe->eleves()->orderBy('nom')->get(),
        ]);
    }

    public function store(
        PresenceRequest $request,
        EmploiDuTemps $emploiDuTemps
    ): RedirectResponse {
        $this->authorize('create', [Presence::class, $emploiDuTemps]);
        $attributes = $request->validated();

        DB::transaction(function () use ($attributes, $emploiDuTemps): void {
            foreach ($attributes['presences'] as $presence) {
                Presence::updateOrCreate(
                    [
                        'emploi_du_temps_id' => $emploiDuTemps->id,
                        'eleve_id' => $presence['eleve_id'],
                        'date_seance' => $attributes['date_seance'],
                    ],
                    [
                        'marquee_par' => auth()->id(),
                        'statut' => $presence['statut'],
                        'remarque' => $presence['remarque'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('maitre.presences.index')->with('status', 'Appel enregistré.');
    }
}
