<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone')->nullable()->after('last_name');
            $table->string('sexe')->nullable()->after('phone'); // App\Enums\SexeUser
            $table->string('statut')->nullable()->after('sexe'); // App\Enums\StatutUser
            $table->string('role')->nullable()->after('statut'); // App\Enums\UserRole
            $table->foreignId('compagnie_id')->nullable()->after('role')->constrained('compagnies')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('compagnie_id');
            $table->dropColumn([
                'first_name',
                'last_name',
                'phone',
                'sexe',
                'statut',
                'role',
            ]);
        });
    }
};
