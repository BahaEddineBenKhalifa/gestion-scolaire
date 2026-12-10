<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EleveRequest;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\User;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Eleve::class);

        return view('admin.eleves.index', [
            'eleves' => DataGrid::paginate(Eleve::with('classe'), $request, [
                'search' => ['nom', 'prenom', 'matricule'],
                'filters' => [
                    'classe' => 'classe_id',
                    'statut' => fn ($query, $value) => $query->where($query->qualifyColumn('is_active'), $value === '1'),
                ],
                'sorts' => [
                    'matricule' => 'matricule',
                    'nom' => fn ($query, $dir) => $query->orderBy('nom', $dir)->orderBy('prenom', $dir),
                    'classe' => DataGrid::byRelated(Classe::class, 'nom', 'classe_id'),
                    'statut' => 'is_active',
                ],
                'default' => ['nom', 'asc'],
            ]),
            'filtres' => [
                'classe' => ['label' => 'Toutes les classes', 'options' => Classe::orderBy('nom')->pluck('nom', 'id')->all()],
                'statut' => ['label' => 'Tous les états', 'options' => ['1' => 'Actifs', '0' => 'Inactifs']],
            ],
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
