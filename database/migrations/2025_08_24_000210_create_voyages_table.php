<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyages', function (Blueprint $table) {
            $table->id();
            $table->time('heure');
            $table->unsignedBigInteger('prix')->default(0);
            $table->unsignedBigInteger('prix_aller_retour')->default(0);
            $table->boolean('is_quotidient')->default(true);
            $table->time('temps')->nullable();
            $table->json('days')->nullable();

            $table->foreignId('trajet_id')->constrained('trajets')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('compagnie_id')->constrained('compagnies')->restrictOnDelete();
            $table->foreignId('classe_id')->default(1)->constrained('classes')->restrictOnDelete();
            $table->foreignId('depart_id')->nullable()->constrained('gares')->cascadeOnDelete();
            $table->foreignId('arrive_id')->nullable()->constrained('gares')->cascadeOnDelete();
            $table->foreignId('statut_id')->default(1)->constrained('statuts');
            $table->integer('nb_pace')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};
