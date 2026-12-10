<?php

namespace App\Http\Controllers\Maitre;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maitre\NoteRequest;
use App\Models\Eleve;
use App\Models\Note;
use App\Support\DataGrid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Note::class);
        $userId = auth()->id();

        $query = Note::with(['eleve', 'enseignement.classe', 'enseignement.matiere'])
            ->whereHas('enseignement', function ($query) use ($userId) {
                $query->where('maitre_id', $userId);
            });

        return view('maitre.notes.index', [
            'notes' => DataGrid::paginate($query, $request, [
                'search' => ['libelle', 'eleve.nom', 'eleve.prenom'],
                'filters' => ['statut' => 'statut'],
                'sorts' => [
                    'eleve' => DataGrid::byRelated(Eleve::class, 'nom', 'eleve_id'),
                    'evaluation' => 'libelle',
                    'note' => 'valeur',
                    'statut' => 'statut',
                    'date' => 'date_evaluation',
                ],
                'default' => ['date', 'desc'],
                'per_page' => 30,
            ]),
            'filtres' => [
                'statut' => ['label' => 'Tous les statuts', 'options' => ['en_attente' => 'En attente', 'validee' => 'Validée']],
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Note::class);

        return view('maitre.notes.create', [
            'enseignements' => auth()->user()->enseignements()
                ->with(['classe.eleves', 'matiere'])
                ->get(),
        ]);
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        $this->authorize('create', Note::class);
        $attributes = $request->validated();
        $attributes['source'] = Note::SOURCE_MANUELLE;
        $attributes['statut'] = Note::STATUT_EN_ATTENTE;

        Note::create($attributes);

        return redirect()->route('maitre.notes.index')->with('status', 'Note transmise pour validation.');
    }

    public function edit(Note $note): View
    {
        $this->authorize('update', $note);
        $note->load(['eleve', 'enseignement.classe.eleves', 'enseignement.matiere']);

        return view('maitre.notes.edit', compact('note'));
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);
        $note->update($request->validated());

        return redirect()->route('maitre.notes.index')->with('status', 'Note mise à jour.');
    }
}
