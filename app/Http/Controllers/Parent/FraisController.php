<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Support\SituationFinanciere;
use Illuminate\Contracts\View\View;

/** Frais de scolarité des enfants : plan d'études, payé, reste, tranches en retard. */
class FraisController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Eleve::class);

        return $this->page(auth()->user()->eleves()->with('classe')->orderBy('prenom')->get());
    }

    public function enfant(Eleve $eleve): View
    {
        $this->authorize('view', $eleve);

        return $this->page(collect([$eleve->load('classe')]));
    }

    private function page($eleves): View
    {
        return view('parent.frais.index', [
            'situations' => $eleves->map(fn (Eleve $eleve) => SituationFinanciere::pour($eleve)),
        ]);
    }
}
