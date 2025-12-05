<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            // Niveau actuel du joueur
            $table->integer('current_level')->default(1);

            // Score total obtenu dans le jeu
            $table->integer('score')->default(0);

            // Auth Laravel
            $table->string('password')->nullable();
            $table->rememberToken();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
