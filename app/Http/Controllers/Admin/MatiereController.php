<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MatiereRequest;
use App\Models\Matiere;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MatiereController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Matiere::class);

        return view('admin.matieres.index', [
            'matieres' => Matiere::orderBy('nom')->paginate(20),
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
