<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Echeancier;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SchoolDemoSeeder extends Seeder
{
    private const DEMO_PASSWORD = 'password';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Les données de démonstration sont réservées aux environnements local et testing.');
        }

        $admin = $this->demoUser('admin@ecole.test', 'Administrateur', User::ROLE_ADMIN);
        $scolarite = $this->demoUser('scolarite@ecole.test', 'Service Scolarité', User::ROLE_SCOLARITE);
        $maitre = $this->demoUser('maitre@ecole.test', 'Yasmine Ben Salem', User::ROLE_MAITRE);
        $parent = $this->demoUser('parent@ecole.test', 'Nadia Ben Ali', User::ROLE_PARENT);
        $secondParent = $this->demoUser('parent2@ecole.test', 'Karim Mansour', User::ROLE_PARENT);

        $anneePrecedente = AnneeScolaire::updateOrCreate(
            ['libelle' => '2025-2026'],
            [
                'date_debut' => '2025-09-01',
                'date_fin' => '2026-06-30',
                'est_active' => false,
            ],
        );
        $annee = AnneeScolaire::updateOrCreate(
            ['libelle' => '2026-2027'],
            [
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-06-30',
                'est_active' => true,
            ],
        );

        $classeA = Classe::updateOrCreate(
            ['annee_scolaire_id' => $annee->id, 'nom' => '6ème A'],
            ['niveau' => '6ème', 'section' => 'A', 'capacite' => 28],
        );
        $classeB = Classe::updateOrCreate(
            ['annee_scolaire_id' => $annee->id, 'nom' => '6ème B'],
            ['niveau' => '6ème', 'section' => 'B', 'capacite' => 28],
        );
        Classe::updateOrCreate(
            ['annee_scolaire_id' => $anneePrecedente->id, 'nom' => '5ème A'],
            ['niveau' => '5ème', 'section' => 'A', 'capacite' => 26],
        );

        $matieres = collect([
            ['code' => 'MAT', 'nom' => 'Mathématiques', 'description' => 'Calcul et résolution de problèmes.'],
            ['code' => 'FRA', 'nom' => 'Français', 'description' => 'Langue française et expression écrite.'],
            ['code' => 'SCI', 'nom' => 'Sciences', 'description' => 'Sciences de la vie et de la Terre.'],
        ])->mapWithKeys(fn (array $matiere) => [
            $matiere['code'] => Matiere::updateOrCreate(
                ['code' => $matiere['code']],
                ['nom' => $matiere['nom'], 'description' => $matiere['description']],
            ),
        ]);

        $eleves = [
            'EL-2026-001' => $this->demoEleve('EL-2026-001', 'Ben Ali', 'Amine', $classeA),
            'EL-2026-002' => $this->demoEleve('EL-2026-002', 'Ben Ali', 'Lina', $classeA),
            'EL-2026-003' => $this->demoEleve('EL-2026-003', 'Mansour', 'Sami', $classeB),
        ];
        $eleves['EL-2026-001']->parents()->syncWithoutDetaching([$parent->id]);
        $eleves['EL-2026-002']->parents()->syncWithoutDetaching([$parent->id]);
        $eleves['EL-2026-003']->parents()->syncWithoutDetaching([$secondParent->id]);

        $enseignements = [
            'math_a' => $this->enseignement($maitre, $classeA, $matieres['MAT']),
            'francais_a' => $this->enseignement($maitre, $classeA, $matieres['FRA']),
            'math_b' => $this->enseignement($maitre, $classeB, $matieres['MAT']),
            'sciences_b' => $this->enseignement($maitre, $classeB, $matieres['SCI']),
        ];

        $seances = [
            'math_a' => $this->seance($enseignements['math_a'], 'lundi', '08:00', '09:00', 'Salle 12'),
            'francais_a' => $this->seance($enseignements['francais_a'], 'mardi', '09:00', '10:00', 'Salle 12'),
            'math_b' => $this->seance($enseignements['math_b'], 'mercredi', '10:00', '11:00', 'Salle 14'),
            'sciences_b' => $this->seance($enseignements['sciences_b'], 'jeudi', '11:00', '12:00', 'Laboratoire'),
        ];

        $this->presence($seances['math_a'], $eleves['EL-2026-001'], $maitre, 'present');
        $this->presence($seances['math_a'], $eleves['EL-2026-002'], $maitre, 'absent', 'Absence à justifier.');
        $this->presence($seances['math_b'], $eleves['EL-2026-003'], $maitre, 'retard', 'Arrivée à 10 h 10.');

        $this->note($enseignements['math_a'], $eleves['EL-2026-001'], 'Évaluation 1', 15, '2026-10-12', $scolarite);
        $this->note(
            $enseignements['math_a'],
            $eleves['EL-2026-002'],
            'Évaluation 1',
            12,
            '2026-10-12',
            $scolarite,
            Note::STATUT_EN_ATTENTE,
        );
        $this->note($enseignements['francais_a'], $eleves['EL-2026-001'], 'Dictée', 14, '2026-10-20', $scolarite);
        $this->note($enseignements['sciences_b'], $eleves['EL-2026-003'], 'Évaluation 1', 17, '2026-10-22', $scolarite);

        $echeanciers = [];
        foreach ($eleves as $matricule => $eleve) {
            $echeanciers[$matricule] = Echeancier::updateOrCreate(
                [
                    'eleve_id' => $eleve->id,
                    'annee_scolaire_id' => $annee->id,
                    'libelle' => '1er trimestre',
                ],
                ['montant_du' => 600, 'date_echeance' => '2026-10-15'],
            );
        }

        $this->paiement(
            $eleves['EL-2026-001'],
            $echeanciers['EL-2026-001'],
            $parent,
            $scolarite,
            300,
            '2026-10-05',
            Paiement::STATUT_VALIDE,
        );
        $this->paiement(
            $eleves['EL-2026-002'],
            $echeanciers['EL-2026-002'],
            $parent,
            $scolarite,
            150,
            '2026-10-06',
            Paiement::STATUT_EN_ATTENTE,
        );
        $this->paiement(
            $eleves['EL-2026-003'],
            $echeanciers['EL-2026-003'],
            $secondParent,
            $scolarite,
            100,
            '2026-10-08',
            Paiement::STATUT_REJETE,
        );

        $this->reclamation(
            $parent,
            $eleves['EL-2026-001'],
            'parent',
            'Question sur le premier échéancier',
            'Pourriez-vous préciser le solde restant du premier trimestre ?',
        );
        $this->reclamation(
            $maitre,
            null,
            'maitre',
            'Demande de matériel pédagogique',
            'La classe aurait besoin de matériel supplémentaire pour les activités scientifiques.',
            Reclamation::STATUT_EN_COURS,
            $scolarite,
            'La demande a été transmise à la direction.',
        );
        $this->reclamation(
            $secondParent,
            $eleves['EL-2026-003'],
            'parent',
            'Suivi du dossier de Sami',
            'Je souhaite vérifier que les coordonnées du dossier sont à jour.',
            Reclamation::STATUT_RESOLUE,
            $scolarite,
            'Les coordonnées ont été vérifiées et mises à jour.',
        );
    }

    private function demoUser(string $email, string $name, string $role): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $isNew = ! $user->exists;
        $user->name = $name;
        $user->role = $role;
        $user->is_active = true;
        $user->email_verified_at = now();

        if ($isNew) {
            $user->password = Hash::make(self::DEMO_PASSWORD);
        }

        $user->save();

        return $user;
    }

    private function demoEleve(string $matricule, string $nom, string $prenom, Classe $classe): Eleve
    {
        return Eleve::updateOrCreate(
            ['matricule' => $matricule],
            [
                'nom' => $nom,
                'prenom' => $prenom,
                'date_naissance' => '2014-04-15',
                'classe_id' => $classe->id,
                'is_active' => true,
            ],
        );
    }

    private function enseignement(User $maitre, Classe $classe, Matiere $matiere): Enseignement
    {
        return Enseignement::updateOrCreate(
            [
                'maitre_id' => $maitre->id,
                'classe_id' => $classe->id,
                'matiere_id' => $matiere->id,
            ],
            [],
        );
    }

    private function seance(
        Enseignement $enseignement,
        string $jour,
        string $debut,
        string $fin,
        string $salle,
    ): EmploiDuTemps {
        return EmploiDuTemps::updateOrCreate(
            [
                'enseignement_id' => $enseignement->id,
                'jour_semaine' => $jour,
                'heure_debut' => $debut,
            ],
            ['heure_fin' => $fin, 'salle' => $salle],
        );
    }

    private function presence(
        EmploiDuTemps $seance,
        Eleve $eleve,
        User $maitre,
        string $statut,
        ?string $remarque = null,
    ): Presence {
        $presence = Presence::query()
            ->where('emploi_du_temps_id', $seance->id)
            ->where('eleve_id', $eleve->id)
            ->whereDate('date_seance', '2026-12-07')
            ->first();

        $presence ??= new Presence([
            'emploi_du_temps_id' => $seance->id,
            'eleve_id' => $eleve->id,
            'date_seance' => '2026-12-07',
        ]);
        $presence->fill([
            'marquee_par' => $maitre->id,
            'statut' => $statut,
            'remarque' => $remarque,
        ])->save();

        return $presence;
    }

    private function note(
        Enseignement $enseignement,
        Eleve $eleve,
        string $libelle,
        float $valeur,
        string $date,
        User $scolarite,
        string $statut = Note::STATUT_VALIDEE,
    ): Note {
        $isValidee = $statut === Note::STATUT_VALIDEE;
        $note = Note::query()
            ->where('enseignement_id', $enseignement->id)
            ->where('eleve_id', $eleve->id)
            ->where('libelle', $libelle)
            ->whereDate('date_evaluation', $date)
            ->first();

        $note ??= new Note([
            'enseignement_id' => $enseignement->id,
            'eleve_id' => $eleve->id,
            'libelle' => $libelle,
            'date_evaluation' => $date,
        ]);
        $note->fill([
            'valeur' => $valeur,
            'bareme' => 20,
            'source' => Note::SOURCE_MANUELLE,
            'statut' => $statut,
            'validee_par' => $isValidee ? $scolarite->id : null,
            'validee_le' => $isValidee ? now() : null,
        ])->save();

        return $note;
    }

    private function paiement(
        Eleve $eleve,
        Echeancier $echeancier,
        User $parent,
        User $scolarite,
        float $montant,
        string $date,
        string $statut,
    ): Paiement {
        $isTraite = $statut !== Paiement::STATUT_EN_ATTENTE;
        $paiement = Paiement::query()
            ->where('eleve_id', $eleve->id)
            ->where('echeancier_id', $echeancier->id)
            ->where('mode', 'Virement')
            ->whereDate('date_paiement', $date)
            ->first();

        $paiement ??= new Paiement([
            'eleve_id' => $eleve->id,
            'echeancier_id' => $echeancier->id,
            'date_paiement' => $date,
            'mode' => 'Virement',
        ]);
        $paiement->fill([
            'declare_par' => $parent->id,
            'valide_par' => $isTraite ? $scolarite->id : null,
            'montant' => $montant,
            'justificatif' => null,
            'statut' => $statut,
            'valide_le' => $isTraite ? now() : null,
        ])->save();

        return $paiement;
    }

    private function reclamation(
        User $auteur,
        ?Eleve $eleve,
        string $type,
        string $sujet,
        string $message,
        string $statut = Reclamation::STATUT_OUVERTE,
        ?User $traiteePar = null,
        ?string $reponse = null,
    ): Reclamation {
        return Reclamation::updateOrCreate(
            ['auteur_id' => $auteur->id, 'sujet' => $sujet],
            [
                'eleve_id' => $eleve?->id,
                'traitee_par' => $traiteePar?->id,
                'type' => $type,
                'message' => $message,
                'statut' => $statut,
                'reponse' => $reponse,
                'traitee_le' => $traiteePar ? now() : null,
            ],
        );
    }
}
