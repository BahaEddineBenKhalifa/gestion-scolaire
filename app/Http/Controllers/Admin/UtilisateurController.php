<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UtilisateurRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UtilisateurController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin.utilisateurs.index', [
            'utilisateurs' => User::query()->orderBy('name')->paginate(20),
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
