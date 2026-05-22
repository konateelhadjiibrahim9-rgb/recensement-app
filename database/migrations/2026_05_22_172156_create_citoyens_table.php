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
    Schema::create('citoyens', function (Blueprint $table) {
        $table->id();
        // Liaison avec la table des utilisateurs (Breeze)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Informations du citoyen
        $table->string('nom');
        $table->string('prenom');
        $table->string('telephone');
        $table->string('localite'); // Ex: Dabou, Grand-Lahou, Jacqueville
        $table->string('profession')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citoyens');
    }
};
