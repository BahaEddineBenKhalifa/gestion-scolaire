<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annees_scolaires', function (Blueprint $table) {
            $table->id();
            $table->string('libelle', 32)->unique();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->boolean('est_active')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annee_scolaire_id')
                ->constrained('annees_scolaires')
                ->restrictOnDelete();
            $table->string('nom', 80);
            $table->string('niveau', 80);
            $table->string('section', 40)->nullable();
            $table->unsignedSmallInteger('capacite')->nullable();
            $table->timestamps();

            $table->unique(['annee_scolaire_id', 'nom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
        Schema::dropIfExists('annees_scolaires');
    }
};
