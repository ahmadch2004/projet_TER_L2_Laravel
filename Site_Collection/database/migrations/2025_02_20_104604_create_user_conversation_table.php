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
        Schema::create('user_conversation', function (Blueprint $table) {
			$table->primary(['user_id', 'conversation_id']);			
			$table->foreignId('user_id')->constrained('users');
            $table->foreignId('conversation_id')->constrained('conversations');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_conversation');
    }
};
