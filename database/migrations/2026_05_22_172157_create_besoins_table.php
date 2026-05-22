<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('besoins', function (Blueprint $table) {
        $table->id();
        // Liaison : Un besoin appartient à un citoyen
        $table->foreignId('citoyen_id')->constrained()->onDelete('cascade');
        
        // Détails du besoin
        $table->string('categorie'); // Ex: Eau, Électricité, Route, Santé
        $table->string('priorite');  // Ex: Faible, Moyenne, Haute
        $table->text('description');
        $table->string('statut')->default('En attente'); // En attente, En cours, Validé
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('besoins');
    }
};
