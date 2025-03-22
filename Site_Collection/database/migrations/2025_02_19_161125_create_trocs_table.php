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
            $table->foreignId('proposeur_id')->constrained('users');
            $table->foreignId('receveur_id')->constrained('users');
            $table->unsignedBigInteger('collection_id_proposeur');
            $table->unsignedBigInteger('collection_id_receveur');
            $table->enum('statut', ['en attente', 'accepté', 'refusé', 'modifié'])->default('en attente');
			$table->date('troc_date');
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
