<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->foreignId('statut_id')->constrained('statuts'); // noActionOnDelete par défaut

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compagnies');
    }
};
