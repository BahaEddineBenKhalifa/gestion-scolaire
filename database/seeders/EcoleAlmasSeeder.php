<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Enseignement;
use App\Models\Matiere;
use App\Models\PlanEtude;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * L'école Almas, telle que sur le relevé 1.pdf (« بطاقة أعداد ») : rien d'autre.
 *
 *   - l'administration et la scolarité ;
 *   - l'enseignante de la fiche (identifiant 40030 = id de son compte) et ses 4 matières (code =
 *     identifiant de colonne) en 5ème Almas, année 2025-2026 ;
 *   - les 13 élèves de la fiche (matricule = identifiant de ligne) ;
 *   - le parent d'une élève (إلين سلام, 32011) ;
 *   - le plan d'études de la 5ème année (1 000 DT en trois tranches).
 *
 * Aucune note, aucun paiement : ils viennent de l'import du relevé et des encaissements.
 * Rejouable sans doublon. Base vierge :
 *
 *   php artisan migrate:fresh --seed --seeder=EcoleAlmasSeeder
 */
class EcoleAlmasSeeder extends Seeder
{
    public const ENSEIGNANT_ID = 40030;

    public const MOT_DE_PASSE = 'password';

    /** Comptes : rôle → [nom, e-mail]. */
    private const COMPTES = [
        User::ROLE_ADMIN => ['Administration Almas', 'admin@ecole-almas.test'],
        User::ROLE_SCOLARITE => ['Scolarité Almas', 'scolarite@ecole-almas.test'],
        User::ROLE_MAITRE => ['Hela Ben Amor', 'hela.benamor@ecole-almas.test'],
        User::ROLE_PARENT => ['Karim Sallem', 'karim.sallem@ecole-almas.test'],
    ];

    /** L'enfant du compte parent (matricule de la fiche). */
    public const ENFANT_DU_PARENT = '32011';

    private const TRANCHES = [
        ['1ère tranche (rentrée)', 400, '2025-09-15'],
        ['2ème tranche', 300, '2026-01-15'],
        ['3ème tranche', 300, '2026-04-15'],
    ];

    private const MATIERES = [
        '20016' => ['Communication orale et récitation', 'التواصل الشفوي و المحفوظات'],
        '20024' => ['Lecture et compréhension', 'قراءة و فهم'],
        '20057' => ['Règles de langue', 'قواعد لغة (رسم/نحو/صرف)'],
        '20040' => ['Production écrite', 'الإنتاج الكتابي'],
    ];

    private const ELEVES = [
        '32011' => ['إلين', 'سلام'],
        '32029' => ['جميلة', 'بعبو'],
        '32037' => ['جود', 'حيدر'],
        '32045' => ['جود', 'سلام'],
        '32052' => ['روى', 'عون'],
        '32060' => ['رشيدة لينا', 'شمام'],
        '32078' => ['سكينة', 'وايس'],
        '32086' => ['سندرا', 'بلحاج علي'],
        '32094' => ['عزيز', 'بن عمار'],
        '32102' => ['كنزة', 'القادري'],
        '32110' => ['لجين', 'الجمني'],
        '32128' => ['محمد الطيب', 'بنحسن'],
        '32136' => ['محمد علي', 'الظاهري'],
    ];

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Les données de démonstration sont réservées aux environnements local et testing.');
        }

        DB::transaction(function (): void {
            $this->compte(User::ROLE_ADMIN);
            $this->compte(User::ROLE_SCOLARITE);
            $enseignant = $this->compte(User::ROLE_MAITRE, self::ENSEIGNANT_ID);

            $annee = AnneeScolaire::updateOrCreate(
                ['libelle' => '2025-2026'],
                ['date_debut' => '2025-09-01', 'date_fin' => '2026-06-30', 'est_active' => true],
            );

            $classe = Classe::updateOrCreate(
                ['annee_scolaire_id' => $annee->id, 'nom' => '5ème Almas'],
                ['niveau' => '5ème année', 'section' => 'Almas (السنة خامسة ألماس)', 'capacite' => 30],
            );

            foreach (self::MATIERES as $code => [$nom, $libelleArabe]) {
                $matiere = Matiere::updateOrCreate(
                    ['code' => (string) $code],
                    ['nom' => $nom, 'description' => $libelleArabe.' — domaine Langue arabe (10017).'],
                );

                Enseignement::firstOrCreate([
                    'maitre_id' => $enseignant->id,
                    'classe_id' => $classe->id,
                    'matiere_id' => $matiere->id,
                ]);
            }

            foreach (self::ELEVES as $matricule => [$prenom, $nom]) {
                Eleve::updateOrCreate(
                    ['matricule' => (string) $matricule],
                    ['prenom' => $prenom, 'nom' => $nom, 'classe_id' => $classe->id, 'is_active' => true],
                );
            }

            $parent = $this->compte(User::ROLE_PARENT);
            $parent->eleves()->syncWithoutDetaching([Eleve::where('matricule', self::ENFANT_DU_PARENT)->value('id')]);

            $plan = PlanEtude::updateOrCreate(
                ['annee_scolaire_id' => $annee->id, 'niveau' => $classe->niveau],
                ['libelle' => 'Frais de scolarité 5ème année'],
            );
            if (! $plan->tranches()->exists()) {
                $plan->tranches()->createMany(array_map(
                    fn (array $t) => ['libelle' => $t[0], 'montant' => $t[1], 'date_echeance' => $t[2]],
                    self::TRANCHES,
                ));
            }
        });
    }

    /** Crée ou met à jour le compte d'un rôle ; l'id est imposé pour l'enseignante de la fiche. */
    private function compte(string $role, ?int $id = null): User
    {
        [$nom, $email] = self::COMPTES[$role];
        $user = ($id ? User::find($id) : null) ?? User::where('email', $email)->first() ?? new User;
        $user->forceFill(array_filter([
            'id' => $id,
            'name' => $nom,
            'email' => $email,
            'password' => $user->password ?? Hash::make(self::MOT_DE_PASSE),
            'role' => $role,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ], fn ($v) => $v !== null))->save();

        // L'id est imposé : sous PostgreSQL, la séquence repart au-delà pour les comptes suivants.
        if ($id !== null && DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('users', 'id'), (SELECT MAX(id) FROM users))");
        }

        return $user;
    }
}
