<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUtilisateurs' => User::count(),
            'totalEleves' => Eleve::count(),
            'totalClasses' => Classe::count(),
            'anneeActive' => AnneeScolaire::where('est_active', true)->first(),
            'paiementsEnAttente' => Paiement::where('statut', Paiement::STATUT_EN_ATTENTE)->count(),
        ]);
    }
}
