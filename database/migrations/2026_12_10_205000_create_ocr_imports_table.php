<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ocr_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignement_id')
                ->constrained('enseignements')
                ->restrictOnDelete();
            $table->foreignId('importe_par')->constrained('users')->restrictOnDelete();
            $table->uuid('request_id')->unique();
            $table->string('fichier_source');
            $table->string('libelle', 120);
            $table->date('date_evaluation');
            $table->string('statut', 32)->default('en_cours');
            $table->json('extraction')->nullable();
            $table->json('lignes_non_associees')->nullable();
            $table->json('erreur')->nullable();
            $table->timestamps();

            $table->index(['enseignement_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ocr_imports');
    }
};
