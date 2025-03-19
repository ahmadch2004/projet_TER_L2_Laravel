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
        Schema::create('objet_troc', function (Blueprint $table) {
            $table->primary(['objet_id', 'troc_id']);
            $table->foreignId('objet_id')->constrained('objets')->onDelete('cascade');
            $table->foreignId('troc_id')->constrained('trocs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objet_troc');
    }
};
