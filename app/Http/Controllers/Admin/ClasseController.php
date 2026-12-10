<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClasseRequest;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ClasseController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Classe::class);

        return view('admin.classes.index', [
            'classes' => Classe::with('anneeScolaire')->orderBy('nom')->paginate(20),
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
