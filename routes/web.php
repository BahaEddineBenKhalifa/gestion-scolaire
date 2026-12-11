<?php

use App\Http\Controllers\Admin\AnneeScolaireController as AdminAnneeScolaireController;
use App\Http\Controllers\Admin\ClasseController as AdminClasseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EleveController as AdminEleveController;
use App\Http\Controllers\Admin\EnseignementController as AdminEnseignementController;
use App\Http\Controllers\Admin\MatiereController as AdminMatiereController;
use App\Http\Controllers\Admin\PlanEtudeController as AdminPlanEtudeController;
use App\Http\Controllers\Admin\UtilisateurController as AdminUtilisateurController;
use App\Http\Controllers\Maitre\DashboardController as MaitreDashboardController;
use App\Http\Controllers\Maitre\EmploiDuTempsController as MaitreEmploiDuTempsController;
use App\Http\Controllers\Maitre\NoteController as MaitreNoteController;
use App\Http\Controllers\Maitre\PresenceController as MaitrePresenceController;
use App\Http\Controllers\Maitre\ReclamationController as MaitreReclamationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;
use App\Http\Controllers\Parent\EleveController as ParentEleveController;
use App\Http\Controllers\Parent\FraisController as ParentFraisController;
use App\Http\Controllers\Parent\PaiementController as ParentPaiementController;
use App\Http\Controllers\Parent\ReclamationController as ParentReclamationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Scolarite\DashboardController as ScolariteDashboardController;
use App\Http\Controllers\Scolarite\EmploiDuTempsController as ScolariteEmploiDuTempsController;
use App\Http\Controllers\Scolarite\FraisController as ScolariteFraisController;
use App\Http\Controllers\Scolarite\NoteController as ScolariteNoteController;
use App\Http\Controllers\Scolarite\PaiementController as ScolaritePaiementController;
use App\Http\Controllers\Scolarite\ReclamationController as ScolariteReclamationController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/about', function () {
    return 'c\'est la page présentation';
})->name('about');

Route::get('/produits', function () {
    return 'c\'est la page produit';
})->name('produits');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/save', function (Request $request) {
    $nom = $request->input('nom');
    $email = $request->input('email');
    $message = $request->input('message');

    return view('contact-result', compact('nom', 'email', 'message'));
})->name('contact.save');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
        User::ROLE_SCOLARITE => redirect()->route('scolarite.dashboard'),
        User::ROLE_MAITRE => redirect()->route('maitre.dashboard'),
        User::ROLE_PARENT => redirect()->route('parent.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('utilisateurs', AdminUtilisateurController::class)->except(['show']);
        Route::resource('classes', AdminClasseController::class)
            ->parameters(['classes' => 'classe'])
            ->except(['show']);
        Route::resource('matieres', AdminMatiereController::class)->except(['show']);
        Route::resource('annees-scolaires', AdminAnneeScolaireController::class)->except(['show']);
        Route::resource('eleves', AdminEleveController::class)
            ->parameters(['eleves' => 'eleve'])
            ->except(['show']);
        Route::resource('enseignements', AdminEnseignementController::class)->except(['show']);
        Route::resource('plans-etudes', AdminPlanEtudeController::class)
            ->parameters(['plans-etudes' => 'plan'])
            ->except(['show']);
    });

Route::middleware(['auth', 'role:scolarite'])
    ->prefix('scolarite')
    ->name('scolarite.')
    ->group(function () {
        Route::get('/', [ScolariteDashboardController::class, 'index'])->name('dashboard');

        Route::get('frais', [ScolariteFraisController::class, 'index'])->name('frais.index');
        Route::get('frais/{eleve}', [ScolariteFraisController::class, 'show'])->name('frais.show');
        Route::get('frais/{eleve}/encaisser', [ScolariteFraisController::class, 'encaisser'])->name('frais.encaisser');
        Route::post('frais/{eleve}/encaisser', [ScolariteFraisController::class, 'enregistrer'])->name('frais.enregistrer');

        Route::get('paiements', [ScolaritePaiementController::class, 'index'])->name('paiements.index');
        Route::get('paiements/{paiement}', [ScolaritePaiementController::class, 'show'])->name('paiements.show');
        Route::patch('paiements/{paiement}/valider', [ScolaritePaiementController::class, 'valider'])
            ->name('paiements.valider');
        Route::patch('paiements/{paiement}/rejeter', [ScolaritePaiementController::class, 'rejeter'])
            ->name('paiements.rejeter');

        Route::get('notes', [ScolariteNoteController::class, 'index'])->name('notes.index');
        Route::post('notes/importer', [ScolariteNoteController::class, 'importer'])->name('notes.importer');
        Route::get('notes/importations/{ocrImport}', [ScolariteNoteController::class, 'importation'])
            ->name('notes.importations.show');
        Route::patch('notes/importations/{ocrImport}/valider', [ScolariteNoteController::class, 'validerImportation'])
            ->name('notes.importations.valider');
        Route::get('notes/{note}/verification', [ScolariteNoteController::class, 'verification'])
            ->name('notes.verification');
        Route::patch('notes/{note}/valider', [ScolariteNoteController::class, 'valider'])
            ->name('notes.valider');

        Route::get('reclamations', [ScolariteReclamationController::class, 'index'])
            ->name('reclamations.index');
        Route::get('reclamations/{reclamation}', [ScolariteReclamationController::class, 'show'])
            ->name('reclamations.show');
        Route::patch('reclamations/{reclamation}/traiter', [ScolariteReclamationController::class, 'traiter'])
            ->name('reclamations.traiter');

        Route::resource('emplois-du-temps', ScolariteEmploiDuTempsController::class)->except(['show']);
    });

Route::middleware(['auth', 'role:maitre'])
    ->prefix('maitre')
    ->name('maitre.')
    ->group(function () {
        Route::get('/', [MaitreDashboardController::class, 'index'])->name('dashboard');
        Route::get('emplois-du-temps', [MaitreEmploiDuTempsController::class, 'index'])
            ->name('emplois-du-temps.index');

        Route::get('emplois-du-temps/{emploiDuTemps}/appel', [MaitrePresenceController::class, 'create'])
            ->name('presences.create');
        Route::post('emplois-du-temps/{emploiDuTemps}/appel', [MaitrePresenceController::class, 'store'])
            ->name('presences.store');
        Route::get('presences', [MaitrePresenceController::class, 'index'])->name('presences.index');

        Route::resource('notes', MaitreNoteController::class)->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
        ]);
        Route::resource('reclamations', MaitreReclamationController::class)->only([
            'index',
            'create',
            'store',
            'show',
        ]);
    });

Route::middleware(['auth', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');
        Route::get('enfants', [ParentEleveController::class, 'index'])->name('enfants.index');
        Route::get('notes', [ParentEleveController::class, 'toutesLesNotes'])->name('notes.index');
        Route::get('planning', [ParentEleveController::class, 'planning'])->name('planning.index');
        Route::get('presences', [ParentEleveController::class, 'toutesLesPresences'])->name('presences.index');
        Route::get('frais', [ParentFraisController::class, 'index'])->name('frais.index');
        Route::get('enfants/{eleve}/notes', [ParentEleveController::class, 'notes'])->name('enfants.notes');
        Route::get('enfants/{eleve}/emploi-du-temps', [ParentEleveController::class, 'emploiDuTemps'])
            ->name('enfants.emploi-du-temps');
        Route::get('enfants/{eleve}/presences', [ParentEleveController::class, 'presences'])
            ->name('enfants.presences');
        Route::get('enfants/{eleve}/echeancier', [ParentFraisController::class, 'enfant'])
            ->name('enfants.echeancier');

        Route::resource('paiements', ParentPaiementController::class)->only([
            'index',
            'create',
            'store',
            'show',
        ]);
        Route::resource('reclamations', ParentReclamationController::class)->only([
            'index',
            'create',
            'store',
            'show',
        ]);
    });

require __DIR__.'/auth.php';

Route::get('/{date}/{num}', [OrderController::class, 'show'])->name('order.show');
