<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Paiement;
use App\Models\PlanEtude;
use App\Models\User;
use App\Support\SituationFinanciere;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $situations = Eleve::with('classe')->get()->map(fn (Eleve $eleve) => SituationFinanciere::pour($eleve));

        return view('admin.dashboard', [
            'frais' => [
                'attendu' => $situations->sum('total'),
                'encaisse' => $situations->sum('paye'),
                'reste' => $situations->sum(fn (SituationFinanciere $s) => $s->reste()),
                'retard' => $situations->sum('retard'),
                'elevesEnRetard' => $situations->filter(fn (SituationFinanciere $s) => $s->retard > 0)->count(),
                'sansPlan' => $situations->filter(fn (SituationFinanciere $s) => $s->plan === null)->count(),
            ],
            'totalPlans' => PlanEtude::count(),
            'totalMatieres' => Matiere::count(),
            'totalUtilisateurs' => User::count(),
            'totalEleves' => Eleve::count(),
            'totalClasses' => Classe::count(),
            'anneeActive' => AnneeScolaire::where('est_active', true)->first(),
            'paiementsEnAttente' => Paiement::where('statut', Paiement::STATUT_EN_ATTENTE)->count(),
        ]);
    }
}
