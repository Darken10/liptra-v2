<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cares', function (Blueprint $table) {
            $table->id();
            $table->string('immatrculation');
            $table->smallInteger('number_place')->default(1);
            $table->string('statut'); // App\Enums\StatutCare
            $table->smallInteger('etat')->default(1);
            $table->string('image_uri')->nullable();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cares');
    }
};
