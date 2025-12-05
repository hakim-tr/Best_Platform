<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('child_id');
            $table->string('game_type')->default('colorshapes');
            $table->string('level', 20)->default('سهل');

            $table->integer('score')->default(0);
            $table->integer('question_index')->default(1);

            $table->json('answers')->nullable();
            $table->json('current_question')->nullable(); // ← هاد العمود جديد

            $table->timestamps();

            $table->foreign('child_id')
                  ->references('id')
                  ->on('table_child')
                  ->onDelete('cascade');

            $table->unique(['child_id', 'game_type', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
