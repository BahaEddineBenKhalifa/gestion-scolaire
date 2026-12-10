<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnneeScolaireRequest;
use App\Models\AnneeScolaire;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnneeScolaireController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AnneeScolaire::class);

        return view('admin.annees-scolaires.index', [
            'anneesScolaires' => DataGrid::paginate(AnneeScolaire::query(), $request, [
                'search' => ['libelle'],
                'filters' => ['etat' => fn ($query, $value) => $query->where('est_active', $value === '1')],
                'sorts' => ['libelle' => 'libelle', 'debut' => 'date_debut', 'fin' => 'date_fin', 'etat' => 'est_active'],
                'default' => ['debut', 'desc'],
            ]),
            'filtres' => [
                'etat' => ['label' => 'Tous les états', 'options' => ['1' => 'Active', '0' => 'Inactive']],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', AnneeScolaire::class);

        return view('admin.annees-scolaires.create');
    }

    public function store(AnneeScolaireRequest $request): RedirectResponse
    {
        $this->authorize('create', AnneeScolaire::class);
        AnneeScolaire::create($request->validated());

        return redirect()->route('admin.annees-scolaires.index')->with('status', 'Année scolaire créée.');
    }

    public function edit(AnneeScolaire $anneesScolaire): View
    {
        $this->authorize('update', $anneesScolaire);

        return view('admin.annees-scolaires.edit', compact('anneesScolaire'));
    }

    public function update(
        AnneeScolaireRequest $request,
        AnneeScolaire $anneesScolaire
    ): RedirectResponse {
        $this->authorize('update', $anneesScolaire);
        $anneesScolaire->update($request->validated());

        return redirect()->route('admin.annees-scolaires.index')->with('status', 'Année scolaire mise à jour.');
    }

    public function destroy(AnneeScolaire $anneesScolaire): RedirectResponse
    {
        $this->authorize('delete', $anneesScolaire);
        $anneesScolaire->delete();

        return redirect()->route('admin.annees-scolaires.index')->with('status', 'Année scolaire supprimée.');
    }
}
