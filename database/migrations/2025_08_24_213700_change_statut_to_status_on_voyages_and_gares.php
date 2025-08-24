<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Voyages: remplacer statut_id par status (string)
        Schema::table('voyages', function (Blueprint $table) {
            if (Schema::hasColumn('voyages', 'statut_id')) {
                $table->dropForeign(['statut_id']);
                $table->dropColumn('statut_id');
            }
            if (! Schema::hasColumn('voyages', 'status')) {
                $table->string('status')->default('Actif')->after('arrive_id');
            }
        });

        // Gares: remplacer statut_id par status (string)
        Schema::table('gares', function (Blueprint $table) {
            if (Schema::hasColumn('gares', 'statut_id')) {
                $table->dropForeign(['statut_id']);
                $table->dropColumn('statut_id');
            }
            if (! Schema::hasColumn('gares', 'status')) {
                $table->string('status')->default('Actif')->after('ville_id');
            }
        });
    }

    public function down(): void
    {
        // Revenir à statut_id (FK) et supprimer status
        Schema::table('voyages', function (Blueprint $table) {
            if (Schema::hasColumn('voyages', 'status')) {
                $table->dropColumn('status');
            }
            if (! Schema::hasColumn('voyages', 'statut_id')) {
                $table->foreignId('statut_id')->default(1)->constrained('statuts');
            }
        });

        Schema::table('gares', function (Blueprint $table) {
            if (Schema::hasColumn('gares', 'status')) {
                $table->dropColumn('status');
            }
            if (! Schema::hasColumn('gares', 'statut_id')) {
                $table->foreignId('statut_id')->constrained('statuts')->restrictOnDelete();
            }
        });
    }
};
