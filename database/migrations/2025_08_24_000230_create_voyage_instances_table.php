<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voyage_instances', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->dateTime('depart_at')->nullable();
            $table->dateTime('arrive_at')->nullable();
            $table->string('statut'); // App\Enums\StatutVoyageInstance
            $table->integer('nb_place_total')->default(0);
            $table->integer('nb_place_dispo')->default(0);

            $table->foreignId('voyage_id')->constrained('voyages')->cascadeOnDelete();
            $table->foreignId('care_id')->nullable()->constrained('cares')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voyage_instances');
    }
};
