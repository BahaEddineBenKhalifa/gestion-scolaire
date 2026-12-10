<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClasseRequest;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Classe::class);

        return view('admin.classes.index', [
            'classes' => DataGrid::paginate(Classe::with('anneeScolaire'), $request, [
                'search' => ['nom', 'niveau', 'section'],
                'filters' => ['annee' => 'annee_scolaire_id'],
                'sorts' => [
                    'nom' => 'nom',
                    'niveau' => 'niveau',
                    'section' => 'section',
                    'annee' => DataGrid::byRelated(AnneeScolaire::class, 'libelle', 'annee_scolaire_id'),
                    'capacite' => 'capacite',
                ],
                'default' => ['nom', 'asc'],
            ]),
            'filtres' => [
                'annee' => ['label' => 'Toutes les années', 'options' => AnneeScolaire::orderByDesc('date_debut')->pluck('libelle', 'id')->all()],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Classe::class);

        return view('admin.classes.create', [
            'anneesScolaires' => AnneeScolaire::orderByDesc('date_debut')->get(),
        ]);
    }

    public function store(ClasseRequest $request): RedirectResponse
    {
        $this->authorize('create', Classe::class);
        Classe::create($request->validated());

        return redirect()->route('admin.classes.index')->with('status', 'Classe créée.');
    }

    public function edit(Classe $classe): View
    {
        $this->authorize('update', $classe);

        return view('admin.classes.edit', [
            'classe' => $classe,
            'anneesScolaires' => AnneeScolaire::orderByDesc('date_debut')->get(),
        ]);
    }

    public function update(ClasseRequest $request, Classe $classe): RedirectResponse
    {
        $this->authorize('update', $classe);
        $classe->update($request->validated());

        return redirect()->route('admin.classes.index')->with('status', 'Classe mise à jour.');
    }

    public function destroy(Classe $classe): RedirectResponse
    {
        $this->authorize('delete', $classe);
        $classe->delete();

        return redirect()->route('admin.classes.index')->with('status', 'Classe supprimée.');
    }
}
