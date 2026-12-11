<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Plans d'études : les frais de scolarité d'un niveau pour une année, découpés en tranches.
 * Chaque élève suit le plan du niveau de sa classe ; ses paiements validés soldent les tranches
 * dans l'ordre de leurs échéances (voir App\Support\SituationFinanciere).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans_etudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annee_scolaire_id')->constrained('annees_scolaires')->restrictOnDelete();
            $table->string('niveau', 80);
            $table->string('libelle', 120);
            $table->timestamps();

            $table->unique(['annee_scolaire_id', 'niveau']);
        });

        Schema::create('plan_tranches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_etude_id')->constrained('plans_etudes')->cascadeOnDelete();
            $table->string('libelle', 80);
            $table->decimal('montant', 10, 2);
            $table->date('date_echeance');
            $table->timestamps();

            $table->index(['plan_etude_id', 'date_echeance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_tranches');
        Schema::dropIfExists('plans_etudes');
    }
};
