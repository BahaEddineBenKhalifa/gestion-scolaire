<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlanEtudeRequest;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\PlanEtude;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Plans d'études : frais de scolarité de chaque niveau pour une année, découpés en tranches. */
class PlanEtudeController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', PlanEtude::class);

        return view('admin.plans-etudes.index', [
            'plans' => DataGrid::paginate(PlanEtude::with(['anneeScolaire', 'tranches']), $request, [
                'search' => ['libelle', 'niveau'],
                'filters' => ['annee' => 'annee_scolaire_id'],
                'sorts' => ['niveau' => 'niveau', 'libelle' => 'libelle'],
                'default' => ['niveau', 'asc'],
            ]),
            'filtres' => [
                'annee' => ['label' => 'Toutes les années', 'options' => AnneeScolaire::orderByDesc('libelle')->pluck('libelle', 'id')->all()],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', PlanEtude::class);

        return view('admin.plans-etudes.create', $this->formulaire());
    }

    public function store(PlanEtudeRequest $request): RedirectResponse
    {
        $this->authorize('create', PlanEtude::class);

        DB::transaction(function () use ($request): void {
            $plan = PlanEtude::create($request->safe()->only(['annee_scolaire_id', 'niveau', 'libelle']));
            $plan->tranches()->createMany($request->tranchesRemplies());
        });

        return redirect()->route('admin.plans-etudes.index')->with('status', 'Plan d’études créé.');
    }

    public function edit(PlanEtude $plan): View
    {
        $this->authorize('update', $plan);

        return view('admin.plans-etudes.edit', ['plan' => $plan->load('tranches')] + $this->formulaire());
    }

    public function update(PlanEtudeRequest $request, PlanEtude $plan): RedirectResponse
    {
        $this->authorize('update', $plan);

        DB::transaction(function () use ($request, $plan): void {
            $plan->update($request->safe()->only(['annee_scolaire_id', 'niveau', 'libelle']));
            $plan->tranches()->delete();
            $plan->tranches()->createMany($request->tranchesRemplies());
        });

        return redirect()->route('admin.plans-etudes.index')->with('status', 'Plan d’études mis à jour.');
    }

    public function destroy(PlanEtude $plan): RedirectResponse
    {
        $this->authorize('delete', $plan);
        $plan->delete();

        return redirect()->route('admin.plans-etudes.index')->with('status', 'Plan d’études supprimé.');
    }

    private function formulaire(): array
    {
        return [
            'annees' => AnneeScolaire::orderByDesc('libelle')->get(),
            'niveaux' => Classe::query()->distinct()->orderBy('niveau')->pluck('niveau'),
            'lignes' => PlanEtudeRequest::LIGNES,
        ];
    }
}
