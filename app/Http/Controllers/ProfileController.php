<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'stats' => $this->activityFor($user),
        ]);
    }

    /**
     * Quelques repères d'activité propres au rôle, affichés sur la fiche de profil (lecture seule).
     *
     * @return list<array{label: string, value: int, icon: string}>
     */
    private function activityFor(User $user): array
    {
        return match ($user->role) {
            User::ROLE_ADMIN => [
                ['label' => 'Utilisateurs', 'value' => User::count(), 'icon' => 'users'],
                ['label' => 'Élèves', 'value' => Eleve::count(), 'icon' => 'student'],
                ['label' => 'Classes', 'value' => Classe::count(), 'icon' => 'school'],
            ],
            User::ROLE_SCOLARITE => [
                ['label' => 'Notes validées', 'value' => $user->notesValidees()->count(), 'icon' => 'check'],
                ['label' => 'Paiements validés', 'value' => $user->paiementsValides()->count(), 'icon' => 'wallet'],
                ['label' => 'Réclamations traitées', 'value' => $user->reclamationsTraitees()->count(), 'icon' => 'message'],
            ],
            User::ROLE_MAITRE => [
                ['label' => 'Enseignements', 'value' => $user->enseignements()->count(), 'icon' => 'book'],
                ['label' => 'Présences saisies', 'value' => $user->presencesMarquees()->count(), 'icon' => 'calendar'],
                ['label' => 'Réclamations', 'value' => $user->reclamationsSoumises()->count(), 'icon' => 'message'],
            ],
            User::ROLE_PARENT => [
                ['label' => 'Enfants suivis', 'value' => $user->eleves()->count(), 'icon' => 'student'],
                ['label' => 'Paiements déclarés', 'value' => $user->paiementsDeclares()->count(), 'icon' => 'wallet'],
                ['label' => 'Réclamations', 'value' => $user->reclamationsSoumises()->count(), 'icon' => 'message'],
            ],
            default => [],
        };
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
