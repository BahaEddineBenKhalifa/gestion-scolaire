<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emplois_du_temps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignement_id')
                ->constrained('enseignements')
                ->restrictOnDelete();
            $table->enum('jour_semaine', [
                'lundi',
                'mardi',
                'mercredi',
                'jeudi',
                'vendredi',
                'samedi',
                'dimanche',
            ]);
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('salle', 80)->nullable();
            $table->timestamps();

            $table->unique(['enseignement_id', 'jour_semaine', 'heure_debut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emplois_du_temps');
    }
};
