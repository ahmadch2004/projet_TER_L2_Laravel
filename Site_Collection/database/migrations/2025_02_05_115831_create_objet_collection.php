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
        Schema::create('objet_collection', function (Blueprint $table) {
            $table->primary(['id_objet', 'id_collection']);
            $table->foreignId('id_objet')->constrained('objets');
            $table->foreignId('id_collection')->constrained('collections');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objet_collection');
    }
};
