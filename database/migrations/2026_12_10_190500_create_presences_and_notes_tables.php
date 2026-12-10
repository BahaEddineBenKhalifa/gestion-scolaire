<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emploi_du_temps_id')
                ->constrained('emplois_du_temps')
                ->restrictOnDelete();
            $table->foreignId('eleve_id')->constrained('eleves')->restrictOnDelete();
            $table->foreignId('marquee_par')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_seance');
            $table->enum('statut', ['present', 'absent', 'retard']);
            $table->text('remarque')->nullable();
            $table->timestamps();

            $table->unique(['emploi_du_temps_id', 'eleve_id', 'date_seance']);
            $table->index(['eleve_id', 'date_seance']);
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignement_id')
                ->constrained('enseignements')
                ->restrictOnDelete();
            $table->foreignId('eleve_id')->constrained('eleves')->restrictOnDelete();
            $table->string('libelle', 120);
            $table->decimal('valeur', 6, 2);
            $table->decimal('bareme', 6, 2)->default(20);
            $table->date('date_evaluation');
            $table->enum('source', ['manuelle', 'ocr'])->default('manuelle');
            $table->enum('statut', ['en_attente', 'validee'])->default('en_attente');
            $table->string('fichier_source')->nullable();
            $table->json('donnees_ocr')->nullable();
            $table->foreignId('validee_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validee_le')->nullable();
            $table->timestamps();

            $table->index(['eleve_id', 'statut']);
            $table->index(['enseignement_id', 'date_evaluation']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
        Schema::dropIfExists('presences');
    }
};
