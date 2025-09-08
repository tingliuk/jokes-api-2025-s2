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
        Schema::create('votes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('joke_id')->constrained()->onDelete('cascade');
        $table->tinyInteger('vote')->default(0); // 1 = like, -1 = dislike, 0 = no vote
        $table->timestamps();

        $table->unique(['user_id', 'joke_id']); // ensure one vote per user per joke
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
