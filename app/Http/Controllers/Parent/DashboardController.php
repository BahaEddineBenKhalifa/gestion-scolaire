<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $parent = auth()->user();
        $eleves = $parent->eleves()->with('classe')->orderBy('nom')->get();

        return view('parent.dashboard', [
            'eleves' => $eleves,
            'paiementsEnAttente' => Paiement::whereIn('eleve_id', $eleves->modelKeys())
                ->where('statut', Paiement::STATUT_EN_ATTENTE)
                ->count(),
        ]);
    }
}
