<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Schema::create('games', function (Blueprint $table) {
        //     $table->id();

        //     $table->foreignId('player_id')
        //           ->constrained()
        //           ->cascadeOnDelete();

        //     $table->integer('current_level')->default(1);
        //     $table->boolean('finished')->default(false);

        //     $table->integer('total_score')->default(0);

        //     $table->timestamps();
        // });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
