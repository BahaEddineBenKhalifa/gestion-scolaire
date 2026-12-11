<?php

namespace App\Support;

use App\Models\Eleve;
use App\Models\Paiement;
use App\Models\PlanEtude;
use App\Models\PlanTranche;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Situation financière d'un élève : le plan d'études de son niveau, ce qui est payé, ce qui reste.
 *
 * Le parent paie quand il veut et ce qu'il veut (100 DT par mois, une tranche entière…). Les
 * paiements validés par la scolarité soldent les tranches dans l'ordre de leurs échéances ; une
 * tranche échue et non soldée est « en retard ». Les déclarations en attente ne comptent pas encore.
 */
final class SituationFinanciere
{
    public const REGLEE = 'reglee';

    public const PARTIELLE = 'partielle';

    public const EN_RETARD = 'en_retard';

    public const A_VENIR = 'a_venir';

    /**
     * @param  Collection<int, array{tranche: PlanTranche, paye: float, reste: float, etat: string}>  $tranches
     */
    private function __construct(
        public readonly Eleve $eleve,
        public readonly ?PlanEtude $plan,
        public readonly Collection $tranches,
        public readonly float $total,
        public readonly float $paye,
        public readonly float $enAttente,
        public readonly float $retard,
    ) {}

    public static function pour(Eleve $eleve, ?Carbon $aujourdhui = null): self
    {
        $aujourdhui ??= today();
        $plan = PlanEtude::pourEleve($eleve->loadMissing('classe'));

        $paye = (float) $eleve->paiements()->where('statut', Paiement::STATUT_VALIDE)->sum('montant');
        $enAttente = (float) $eleve->paiements()->where('statut', Paiement::STATUT_EN_ATTENTE)->sum('montant');

        $disponible = $paye;
        $retard = 0.0;
        $tranches = collect($plan?->tranches ?? [])->map(function ($tranche) use (&$disponible, &$retard, $aujourdhui) {
            $montant = (float) $tranche->montant;
            $affecte = min($montant, max(0.0, $disponible));
            $disponible -= $affecte;
            $reste = round($montant - $affecte, 2);
            $echue = $tranche->date_echeance->lt($aujourdhui);
            if ($echue) {
                $retard += $reste;
            }

            return [
                'tranche' => $tranche,
                'paye' => round($affecte, 2),
                'reste' => $reste,
                'etat' => match (true) {
                    $reste <= 0 => self::REGLEE,
                    $echue => self::EN_RETARD,
                    $affecte > 0 => self::PARTIELLE,
                    default => self::A_VENIR,
                },
            ];
        });

        return new self($eleve, $plan, $tranches, $plan?->montantTotal() ?? 0.0, $paye, $enAttente, round($retard, 2));
    }

    public function reste(): float
    {
        return max(0.0, round($this->total - $this->paye, 2));
    }

    /** Payé au-delà du plan (avance). */
    public function avance(): float
    {
        return max(0.0, round($this->paye - $this->total, 2));
    }

    public function pourcentage(): int
    {
        return $this->total > 0 ? (int) min(100, round($this->paye / $this->total * 100)) : 0;
    }

    /** Prochaine tranche à régler (la plus ancienne non soldée). */
    public function prochaine(): ?array
    {
        return $this->tranches->first(fn (array $ligne) => $ligne['reste'] > 0);
    }

    public function etat(): string
    {
        return match (true) {
            $this->plan === null => 'sans_plan',
            $this->reste() <= 0 => self::REGLEE,
            $this->retard > 0 => self::EN_RETARD,
            default => 'a_jour',
        };
    }

    public static function montant(float $valeur): string
    {
        return number_format($valeur, 2, ',', ' ').' DT';
    }
}
