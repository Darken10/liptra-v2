<?php

use App\Enums\StatutCompagnie;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compagnies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('sigle')->unique();
            $table->string('slogant')->nullable();
            $table->text('description')->nullable();
            $table->string('logo_uri')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('statut', array_column(StatutCompagnie::cases(), 'value'))->default(StatutCompagnie::Actif->value);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compagnies');
    }
};
