<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Presence;
use App\Support\Agenda;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Eleve::class);

        return view('parent.enfants.index', [
            'eleves' => auth()->user()->eleves()->with('classe')->orderBy('nom')->paginate(20),
        ]);
    }

    /** Notes validées de tous les enfants du parent ; filtre par enfant et par matière. */
    public function toutesLesNotes(Request $request): View
    {
        $this->authorize('viewAny', Eleve::class);

        return $this->listeNotes($request);
    }

    /** Notes d'un enfant : la même liste, filtrée sur lui. */
    public function notes(Request $request, Eleve $eleve): View
    {
        $this->authorize('view', $eleve);
        $request->query->set('enfant', (string) $eleve->id);

        return $this->listeNotes($request);
    }

    private function listeNotes(Request $request): View
    {
        $enfants = auth()->user()->eleves()->orderBy('prenom')->get();
        $matieres = Matiere::whereHas('enseignements.classe', fn (Builder $query) => $query->whereIn('id', $enfants->pluck('classe_id')))
            ->orderBy('nom')->pluck('nom', 'id');

        return view('parent.notes.index', [
            'notes' => DataGrid::paginate(
                Note::with(['eleve', 'enseignement.matiere', 'enseignement.maitre'])
                    ->whereIn('eleve_id', $enfants->modelKeys())
                    ->where('statut', Note::STATUT_VALIDEE),
                $request,
                [
                    'search' => ['libelle', 'enseignement.matiere.nom'],
                    'filters' => [
                        'enfant' => 'eleve_id',
                        'matiere' => fn (Builder $query, string $id) => $query->whereHas('enseignement', fn (Builder $e) => $e->where('matiere_id', $id)),
                    ],
                    'sorts' => ['evaluation' => 'libelle', 'date' => 'date_evaluation', 'note' => 'valeur'],
                    'default' => ['date', 'desc'],
                    'per_page' => 30,
                ],
            ),
            'unSeulEnfant' => $enfants->count() === 1,
            'filtres' => array_filter([
                'enfant' => $enfants->count() > 1 ? ['label' => 'Tous mes enfants', 'options' => $enfants->mapWithKeys(fn ($e) => [$e->id => $e->prenom.' '.$e->nom])->all()] : null,
                'matiere' => ['label' => 'Toutes les matières', 'options' => $matieres->all()],
            ]),
        ]);
    }

    /** Planning : la semaine de la classe d'un enfant, en agenda (onglet par enfant s'il y en a plusieurs). */
    public function planning(Request $request): View
    {
        $this->authorize('viewAny', Eleve::class);
        $enfants = auth()->user()->eleves()->with('classe')->orderBy('prenom')->get();
        $enfant = $enfants->firstWhere('id', (int) $request->query('enfant')) ?? $enfants->first();

        return view('parent.planning.index', [
            'enfants' => $enfants,
            'enfant' => $enfant,
            'agenda' => Agenda::semaine(
                $enfant ? EmploiDuTemps::with(['enseignement.matiere', 'enseignement.maitre', 'enseignement.classe'])
                    ->whereHas('enseignement', fn (Builder $query) => $query->where('classe_id', $enfant->classe_id))
                    ->get() : collect(),
                'parent',
            ),
        ]);
    }

    public function emploiDuTemps(Request $request, Eleve $eleve): View
    {
        $this->authorize('view', $eleve);
        $request->query->set('enfant', (string) $eleve->id);

        return $this->planning($request);
    }

    /** Présences de tous les enfants, avec le bilan présent / absent / en retard. */
    public function toutesLesPresences(Request $request): View
    {
        $this->authorize('viewAny', Eleve::class);
        $enfants = auth()->user()->eleves()->orderBy('prenom')->get();
        $base = Presence::whereIn('eleve_id', $enfants->modelKeys());
        $enfant = $request->query('enfant');

        return view('parent.presences.index', [
            'presences' => DataGrid::paginate((clone $base)->with(['eleve', 'emploiDuTemps.enseignement.matiere']), $request, [
                'filters' => ['enfant' => 'eleve_id', 'statut' => 'statut'],
                'sorts' => ['date' => 'date_seance', 'statut' => 'statut'],
                'default' => ['date', 'desc'],
                'per_page' => 30,
            ]),
            'bilan' => (clone $base)->when(is_string($enfant) && $enfant !== '', fn ($q) => $q->where('eleve_id', $enfant))
                ->selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut'),
            'unSeulEnfant' => $enfants->count() === 1,
            'filtres' => array_filter([
                'enfant' => $enfants->count() > 1 ? ['label' => 'Tous mes enfants', 'options' => $enfants->mapWithKeys(fn ($e) => [$e->id => $e->prenom.' '.$e->nom])->all()] : null,
                'statut' => ['label' => 'Tous les statuts', 'options' => ['present' => 'Présent', 'absent' => 'Absent', 'retard' => 'En retard']],
            ]),
        ]);
    }

    public function presences(Request $request, Eleve $eleve): View
    {
        $this->authorize('view', $eleve);
        $request->query->set('enfant', (string) $eleve->id);

        return $this->toutesLesPresences($request);
    }
}
