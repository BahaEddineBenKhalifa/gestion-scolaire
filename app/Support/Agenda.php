<?php

namespace App\Support;

use App\Models\EmploiDuTemps;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Semaine type d'un emploi du temps, prête pour la grille horaire (composant x-agenda) : une
 * colonne par jour, chaque séance placée selon ses heures, les séances simultanées côte à côte.
 */
final class Agenda
{
    public const JOURS = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];

    /** Hauteur d'une heure dans la grille, en pixels. */
    public const HEURE_PX = 72;

    /** Couleurs des matières : [fond, bordure, texte]. */
    private const PALETTE = [
        ['#eef2ff', '#6366f1', '#3730a3'],
        ['#ecfdf5', '#10b981', '#065f46'],
        ['#fff7ed', '#f97316', '#9a3412'],
        ['#fdf2f8', '#ec4899', '#9d174d'],
        ['#f0f9ff', '#0ea5e9', '#075985'],
        ['#fefce8', '#eab308', '#854d0e'],
        ['#f5f3ff', '#8b5cf6', '#5b21b6'],
        ['#f0fdfa', '#14b8a6', '#115e59'],
    ];

    /**
     * @param  Collection<int, EmploiDuTemps>  $seances  avec enseignement.matiere, .classe et .maitre
     * @param  'maitre'|'parent'  $pointDeVue  le maître voit la classe, le parent voit le maître
     */
    public static function semaine(Collection $seances, string $pointDeVue, ?Carbon $maintenant = null): array
    {
        $maintenant ??= now();
        $minutes = fn (string $heure) => (int) substr($heure, 0, 2) * 60 + (int) substr($heure, 3, 2);

        $debut = (int) floor(min(8 * 60, $seances->min(fn ($s) => $minutes($s->heure_debut)) ?? 8 * 60) / 60);
        $fin = (int) ceil(max(17 * 60, $seances->max(fn ($s) => $minutes($s->heure_fin)) ?? 17 * 60) / 60);

        $couleurs = $seances->pluck('enseignement.matiere')->filter()->unique('id')->sortBy('nom')->values()
            ->mapWithKeys(fn ($matiere, $i) => [$matiere->id => self::PALETTE[$i % count(self::PALETTE)]]);

        $lundi = $maintenant->copy()->startOfWeek(Carbon::MONDAY);
        $joursAffiches = array_slice(self::JOURS, 0, $seances->contains('jour_semaine', 'dimanche') ? 7 : 6);

        $colonnes = [];
        foreach ($joursAffiches as $index => $jour) {
            $date = $lundi->copy()->addDays($index);
            $duJour = $seances->where('jour_semaine', $jour)->sortBy(fn ($s) => $minutes($s->heure_debut))->values();

            $colonnes[] = [
                'jour' => $jour,
                'date' => $date,
                'aujourdhui' => $date->isSameDay($maintenant),
                'seances' => self::placer($duJour, $minutes, $debut, $couleurs, $pointDeVue),
            ];
        }

        $minuteCourante = $maintenant->hour * 60 + $maintenant->minute;

        return [
            'debut' => $debut,
            'fin' => $fin,
            'hauteur' => ($fin - $debut) * self::HEURE_PX,
            'colonnes' => $colonnes,
            'maintenant' => $minuteCourante >= $debut * 60 && $minuteCourante <= $fin * 60
                ? (int) round(($minuteCourante - $debut * 60) * self::HEURE_PX / 60)
                : null,
            'legende' => $seances->pluck('enseignement.matiere')->filter()->unique('id')->sortBy('nom')
                ->map(fn ($matiere) => ['nom' => $matiere->nom, 'couleur' => $couleurs[$matiere->id][1]])->values(),
            'total' => $seances->count(),
        ];
    }

    /** Position de chaque séance d'un jour ; les séances qui se chevauchent se partagent la largeur. */
    private static function placer(Collection $seances, callable $minutes, int $debut, Collection $couleurs, string $pointDeVue): array
    {
        $placees = [];
        $finDesVoies = [];
        $groupe = [];
        $finGroupe = 0;

        $fermerGroupe = function () use (&$groupe, &$placees, &$finDesVoies) {
            $voies = max(1, count($finDesVoies));
            foreach ($groupe as $i) {
                $placees[$i]['voies'] = $voies;
            }
            $groupe = [];
            $finDesVoies = [];
        };

        foreach ($seances as $seance) {
            $de = $minutes($seance->heure_debut);
            $a = $minutes($seance->heure_fin);
            if ($groupe !== [] && $de >= $finGroupe) {
                $fermerGroupe();
            }

            $voie = collect($finDesVoies)->search(fn ($finVoie) => $finVoie <= $de);
            if ($voie === false) {
                $voie = count($finDesVoies);
            }
            $finDesVoies[$voie] = $a;
            $finGroupe = max($finGroupe, $a);

            $enseignement = $seance->enseignement;
            [$fond, $bordure, $texte] = $couleurs[$enseignement?->matiere?->id] ?? self::PALETTE[0];

            $placees[] = [
                'seance' => $seance,
                'matiere' => $enseignement?->matiere?->nom ?? 'Séance',
                'detail' => $pointDeVue === 'maitre' ? $enseignement?->classe?->nom : $enseignement?->maitre?->name,
                'horaire' => substr($seance->heure_debut, 0, 5).' – '.substr($seance->heure_fin, 0, 5),
                'salle' => $seance->salle,
                'top' => (int) round(($de - $debut * 60) * self::HEURE_PX / 60),
                'hauteur' => (int) max(28, round(($a - $de) * self::HEURE_PX / 60) - 3),
                'voie' => $voie,
                'voies' => 1,
                'fond' => $fond,
                'bordure' => $bordure,
                'texte' => $texte,
            ];
            $groupe[] = array_key_last($placees);
        }
        $fermerGroupe();

        return $placees;
    }
}
