<?php

namespace Tests\Feature;

use App\Models\Echeancier;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use App\Models\Enseignement;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Presence;
use App\Models\Reclamation;
use App\Models\User;
use Database\Seeders\SchoolDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SchoolDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_role_accounts_and_coherent_school_demo_data_idempotently(): void
    {
        Artisan::call('db:seed');

        $this->assertSame(5, User::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@ecole.test', 'role' => User::ROLE_ADMIN]);
        $this->assertDatabaseHas('users', ['email' => 'scolarite@ecole.test', 'role' => User::ROLE_SCOLARITE]);
        $this->assertDatabaseHas('users', ['email' => 'maitre@ecole.test', 'role' => User::ROLE_MAITRE]);
        $this->assertDatabaseHas('users', ['email' => 'parent@ecole.test', 'role' => User::ROLE_PARENT]);
        $this->assertTrue(Hash::check('password', User::where('email', 'admin@ecole.test')->firstOrFail()->password));

        $parent = User::where('email', 'parent@ecole.test')->firstOrFail();
        $secondParent = User::where('email', 'parent2@ecole.test')->firstOrFail();
        $this->assertCount(2, $parent->eleves);
        $this->assertCount(1, $secondParent->eleves);
        $this->assertSame(3, Eleve::count());
        $this->assertSame(4, Enseignement::count());
        $this->assertSame(4, EmploiDuTemps::count());
        $this->assertSame(3, Presence::count());
        $this->assertSame(4, Note::count());
        $this->assertSame(1, Note::where('statut', Note::STATUT_EN_ATTENTE)->count());
        $this->assertSame(3, Echeancier::count());
        $this->assertSame(3, Paiement::count());
        $this->assertSame(3, Reclamation::count());

        Artisan::call('db:seed');

        $this->assertSame(5, User::count());
        $this->assertSame(3, Eleve::count());
        $this->assertSame(4, Enseignement::count());
        $this->assertSame(4, EmploiDuTemps::count());
        $this->assertSame(3, Presence::count());
        $this->assertSame(4, Note::count());
        $this->assertSame(3, Echeancier::count());
        $this->assertSame(3, Paiement::count());
        $this->assertSame(3, Reclamation::count());
    }

    public function test_demo_seeder_refuses_non_local_environments(): void
    {
        config(['app.env' => 'production']);
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Les données de démonstration sont réservées');

        app(SchoolDemoSeeder::class)->run();
    }
}
