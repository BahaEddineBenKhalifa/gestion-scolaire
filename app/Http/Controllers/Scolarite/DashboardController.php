<?php

namespace App\Http\Controllers\Scolarite;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Reclamation;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('scolarite.dashboard', [
            'paiementsEnAttente' => Paiement::where('statut', Paiement::STATUT_EN_ATTENTE)->count(),
            'notesEnAttente' => Note::where('statut', Note::STATUT_EN_ATTENTE)->count(),
            'reclamationsOuvertes' => Reclamation::whereIn('statut', [
                Reclamation::STATUT_OUVERTE,
                Reclamation::STATUT_EN_COURS,
            ])->count(),
        ]);
    }
}
