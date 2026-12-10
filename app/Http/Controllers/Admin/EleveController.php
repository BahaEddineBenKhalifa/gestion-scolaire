<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EleveRequest;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EleveController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Eleve::class);

        return view('admin.eleves.index', [
            'eleves' => Eleve::with('classe')->orderBy('nom')->paginate(20),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Eleve::class);

        return view('admin.eleves.create', [
            'classes' => Classe::orderBy('nom')->get(),
            'parents' => User::where('role', User::ROLE_PARENT)->orderBy('name')->get(),
        ]);
    }

    public function store(EleveRequest $request): RedirectResponse
    {
        $this->authorize('create', Eleve::class);
        $attributes = $request->validated();
        $parentIds = $attributes['parent_ids'] ?? [];
        unset($attributes['parent_ids']);

        $eleve = Eleve::create($attributes);
        $eleve->parents()->sync($parentIds);

        return redirect()->route('admin.eleves.index')->with('status', 'Élève créé.');
    }

    public function edit(Eleve $eleve): View
    {
        $this->authorize('update', $eleve);

        return view('admin.eleves.edit', [
            'eleve' => $eleve->load('parents'),
            'classes' => Classe::orderBy('nom')->get(),
            'parents' => User::where('role', User::ROLE_PARENT)->orderBy('name')->get(),
        ]);
    }

    public function update(EleveRequest $request, Eleve $eleve): RedirectResponse
    {
        $this->authorize('update', $eleve);
        $attributes = $request->validated();
        $parentIds = $attributes['parent_ids'] ?? null;
        unset($attributes['parent_ids']);

        $eleve->update($attributes);

        if ($parentIds !== null) {
            $eleve->parents()->sync($parentIds);
        }

        return redirect()->route('admin.eleves.index')->with('status', 'Élève mis à jour.');
    }

    public function destroy(Eleve $eleve): RedirectResponse
    {
        $this->authorize('delete', $eleve);
        $eleve->delete();

        return redirect()->route('admin.eleves.index')->with('status', 'Élève supprimé.');
    }
}
