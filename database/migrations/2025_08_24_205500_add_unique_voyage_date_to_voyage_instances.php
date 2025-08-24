<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('voyage_instances', function (Blueprint $table) {
            // Ajoute un index unique sur (voyage_id, date) pour empêcher les doublons
            $table->unique(['voyage_id', 'date'], 'voyage_instances_voyage_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('voyage_instances', function (Blueprint $table) {
            $table->dropUnique('voyage_instances_voyage_date_unique');
        });
    }
};
