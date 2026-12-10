<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MatiereRequest;
use App\Models\Matiere;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Matiere::class);

        return view('admin.matieres.index', [
            'matieres' => DataGrid::paginate(Matiere::query(), $request, [
                'search' => ['code', 'nom', 'description'],
                'sorts' => ['code' => 'code', 'nom' => 'nom'],
                'default' => ['nom', 'asc'],
            ]),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Matiere::class);

        return view('admin.matieres.create');
    }

    public function store(MatiereRequest $request): RedirectResponse
    {
        $this->authorize('create', Matiere::class);
        Matiere::create($request->validated());

        return redirect()->route('admin.matieres.index')->with('status', 'Matière créée.');
    }

    public function edit(Matiere $matiere): View
    {
        $this->authorize('update', $matiere);

        return view('admin.matieres.edit', compact('matiere'));
    }

    public function update(MatiereRequest $request, Matiere $matiere): RedirectResponse
    {
        $this->authorize('update', $matiere);
        $matiere->update($request->validated());

        return redirect()->route('admin.matieres.index')->with('status', 'Matière mise à jour.');
    }

    public function destroy(Matiere $matiere): RedirectResponse
    {
        $this->authorize('delete', $matiere);
        $matiere->delete();

        return redirect()->route('admin.matieres.index')->with('status', 'Matière supprimée.');
    }
}
