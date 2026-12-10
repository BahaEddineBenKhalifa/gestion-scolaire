<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EnseignementRequest;
use App\Models\Classe;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\User;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnseignementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Enseignement::class);

        return view('admin.enseignements.index', [
            'enseignements' => DataGrid::paginate(Enseignement::with(['maitre', 'classe', 'matiere']), $request, [
                'search' => ['maitre.name', 'classe.nom', 'matiere.nom'],
                'filters' => ['maitre' => 'maitre_id', 'classe' => 'classe_id', 'matiere' => 'matiere_id'],
                'sorts' => [
                    'maitre' => DataGrid::byRelated(User::class, 'name', 'maitre_id'),
                    'classe' => DataGrid::byRelated(Classe::class, 'nom', 'classe_id'),
                    'matiere' => DataGrid::byRelated(Matiere::class, 'nom', 'matiere_id'),
                    'recent' => 'created_at',
                ],
                'default' => ['recent', 'desc'],
            ]),
            'filtres' => [
                'maitre' => ['label' => 'Tous les enseignants', 'options' => User::where('role', User::ROLE_MAITRE)->orderBy('name')->pluck('name', 'id')->all()],
                'classe' => ['label' => 'Toutes les classes', 'options' => Classe::orderBy('nom')->pluck('nom', 'id')->all()],
                'matiere' => ['label' => 'Toutes les matières', 'options' => Matiere::orderBy('nom')->pluck('nom', 'id')->all()],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Enseignement::class);

        return view('admin.enseignements.create', $this->formOptions());
    }

    public function store(EnseignementRequest $request): RedirectResponse
    {
        $this->authorize('create', Enseignement::class);
        Enseignement::create($request->validated());

        return redirect()->route('admin.enseignements.index')->with('status', 'Affectation créée.');
    }

    public function edit(Enseignement $enseignement): View
    {
        $this->authorize('update', $enseignement);

        return view('admin.enseignements.edit', [
            'enseignement' => $enseignement,
            ...$this->formOptions(),
        ]);
    }

    public function update(EnseignementRequest $request, Enseignement $enseignement): RedirectResponse
    {
        $this->authorize('update', $enseignement);
        $enseignement->update($request->validated());

        return redirect()->route('admin.enseignements.index')->with('status', 'Affectation mise à jour.');
    }

    public function destroy(Enseignement $enseignement): RedirectResponse
    {
        $this->authorize('delete', $enseignement);
        $enseignement->delete();

        return redirect()->route('admin.enseignements.index')->with('status', 'Affectation supprimée.');
    }

    private function formOptions(): array
    {
        return [
            'maitres' => User::where('role', User::ROLE_MAITRE)->orderBy('name')->get(),
            'classes' => Classe::with('anneeScolaire')->orderBy('nom')->get(),
            'matieres' => Matiere::orderBy('nom')->get(),
        ];
    }
}
