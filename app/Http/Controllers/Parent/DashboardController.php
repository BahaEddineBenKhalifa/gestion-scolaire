<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Paiement;
use App\Support\SituationFinanciere;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $parent = auth()->user();
        $eleves = $parent->eleves()->with('classe')->orderBy('prenom')->get();
        $situations = $eleves->mapWithKeys(fn ($eleve) => [$eleve->id => SituationFinanciere::pour($eleve)]);

        return view('parent.dashboard', [
            'eleves' => $eleves,
            'situations' => $situations,
            'reste' => $situations->sum(fn (SituationFinanciere $s) => $s->reste()),
            'retard' => $situations->sum(fn (SituationFinanciere $s) => $s->retard),
            'paiementsEnAttente' => Paiement::whereIn('eleve_id', $eleves->modelKeys())
                ->where('statut', Paiement::STATUT_EN_ATTENTE)
                ->count(),
            'dernieresNotes' => Note::with(['eleve', 'enseignement.matiere'])
                ->whereIn('eleve_id', $eleves->modelKeys())
                ->where('statut', Note::STATUT_VALIDEE)
                ->latest('validee_le')->latest('id')
                ->limit(6)->get(),
        ]);
    }
}
