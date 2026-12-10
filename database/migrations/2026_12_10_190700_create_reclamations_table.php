<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auteur_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('eleve_id')->nullable()->constrained('eleves')->nullOnDelete();
            $table->foreignId('traitee_par')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['parent', 'maitre']);
            $table->string('sujet', 180);
            $table->text('message');
            $table->enum('statut', ['ouverte', 'en_cours', 'resolue', 'rejetee'])
                ->default('ouverte');
            $table->text('reponse')->nullable();
            $table->timestamp('traitee_le')->nullable();
            $table->timestamps();

            $table->index(['statut', 'created_at']);
            $table->index(['auteur_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};
