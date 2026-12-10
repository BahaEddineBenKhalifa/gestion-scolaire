<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('echeanciers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->restrictOnDelete();
            $table->foreignId('annee_scolaire_id')
                ->constrained('annees_scolaires')
                ->restrictOnDelete();
            $table->string('libelle', 120);
            $table->decimal('montant_du', 10, 2);
            $table->date('date_echeance');
            $table->timestamps();

            $table->unique(['id', 'eleve_id']);
            $table->index(['eleve_id', 'date_echeance']);
        });

        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->restrictOnDelete();
            $table->unsignedBigInteger('echeancier_id')->nullable();
            $table->foreignId('declare_par')->constrained('users')->restrictOnDelete();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');
            $table->string('mode', 50);
            $table->string('justificatif')->nullable();
            $table->enum('statut', ['en_attente', 'valide', 'rejete'])->default('en_attente');
            $table->timestamp('valide_le')->nullable();
            $table->timestamps();

            $table->foreign(['echeancier_id', 'eleve_id'])
                ->references(['id', 'eleve_id'])
                ->on('echeanciers')
                ->restrictOnDelete();
            $table->index(['eleve_id', 'statut']);
            $table->index(['echeancier_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
        Schema::dropIfExists('echeanciers');
    }
};
