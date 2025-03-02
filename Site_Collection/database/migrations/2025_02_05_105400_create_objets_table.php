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
        Schema::create('objets', function (Blueprint $table) {
            $table->id();
			$table->string('nom_objet', 50);
			$table->string('mot_clé', 50);
			$table->string('description_objet', 100);
            $table->string('image');
			$table->boolean('statut_auth')->default(false);
			$table->boolean('unicite')->default(false);
			$table->foreignId('collection_id')->constrained('collections');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objets');
    }
};
