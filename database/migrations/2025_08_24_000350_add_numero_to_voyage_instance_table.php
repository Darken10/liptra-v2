<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voyage_instances', function (Blueprint $table) {
            $table->string('numero')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('voyage_instances', function (Blueprint $table) {
            $table->dropColumn('numero');
        });
    }
};
