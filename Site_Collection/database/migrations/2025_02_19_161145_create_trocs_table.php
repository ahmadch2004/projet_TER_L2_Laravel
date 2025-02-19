<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trocs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user_propose')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_user_recoit')->constrained('users')->onDelete('cascade');
            $table->enum('statut', ['en attente', 'accepté', 'refusé'])->default('en attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trocs');
    }
};
