<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('nom', 120);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('enseignements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maitre_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('classe_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('matiere_id')->constrained('matieres')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['maitre_id', 'classe_id', 'matiere_id']);
            $table->index(['classe_id', 'matiere_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enseignements');
        Schema::dropIfExists('matieres');
    }
};
