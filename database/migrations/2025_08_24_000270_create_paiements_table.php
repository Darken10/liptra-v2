<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('provider')->nullable();
            $table->string('moyen'); // App\Enums\MoyenPayment
            $table->string('statut'); // App\Enums\StatutPayement
            $table->unsignedBigInteger('montant')->default(0);
            $table->string('currency', 3)->default('XOF');
            $table->json('meta')->nullable();
            $table->dateTime('paid_at')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->foreignId('voyage_instance_id')->nullable()->constrained('voyage_instances')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
