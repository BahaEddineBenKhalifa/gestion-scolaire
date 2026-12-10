<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UtilisateurRequest;
use App\Models\User;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin.utilisateurs.index', [
            'utilisateurs' => DataGrid::paginate(User::query(), $request, [
                'search' => ['name', 'email'],
                'filters' => [
                    'role' => 'role',
                    'statut' => fn ($query, $value) => $query->where($query->qualifyColumn('is_active'), $value === '1'),
                ],
                'sorts' => ['nom' => 'name', 'email' => 'email', 'role' => 'role', 'statut' => 'is_active'],
                'default' => ['nom', 'asc'],
            ]),
            'filtres' => [
                'role' => ['label' => 'Tous les rôles', 'options' => [
                    User::ROLE_ADMIN => 'Administrateur',
                    User::ROLE_SCOLARITE => 'Scolarité',
                    User::ROLE_MAITRE => 'Maître',
                    User::ROLE_PARENT => 'Parent',
                ]],
                'statut' => ['label' => 'Tous les états', 'options' => ['1' => 'Actifs', '0' => 'Inactifs']],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.utilisateurs.create');
    }

    public function store(UtilisateurRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);
        $attributes = $request->validated();
        unset($attributes['password_confirmation']);

        User::create($attributes);

        return redirect()->route('admin.utilisateurs.index')->with('status', 'Compte créé.');
    }

    public function edit(User $utilisateur): View
    {
        $this->authorize('update', $utilisateur);

        return view('admin.utilisateurs.edit', compact('utilisateur'));
    }

    public function update(UtilisateurRequest $request, User $utilisateur): RedirectResponse
    {
        $this->authorize('update', $utilisateur);
        $attributes = $request->validated();
        unset($attributes['password_confirmation']);

        if (empty($attributes['password'])) {
            unset($attributes['password']);
        }

        $utilisateur->update($attributes);

        return redirect()->route('admin.utilisateurs.index')->with('status', 'Compte mis à jour.');
    }

    public function destroy(User $utilisateur): RedirectResponse
    {
        $this->authorize('delete', $utilisateur);
        $utilisateur->delete();

        return redirect()->route('admin.utilisateurs.index')->with('status', 'Compte supprimé.');
    }
}
