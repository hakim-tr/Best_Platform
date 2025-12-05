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
    {}
//         // migration create_questions_table
// Schema::create('questions', function (Blueprint $table) {
//     $table->id();
//     $table->string('question');
//     $table->string('option1');
//     $table->string('option2');
//     $table->string('option3');
//     $table->string('correct_answer');
//     $table->integer('level');
//     $table->timestamps();
// });

// // migration user_levels
// Schema::create('user_levels', function (Blueprint $table) {
//     $table->id();
//     $table->foreignId('user_id')->constrained()->onDelete('cascade');
//     $table->integer('level')->default(1);
//     $table->integer('score')->default(0);
//     $table->boolean('completed')->default(false);
//     $table->timestamps();
// });

//     }

    /**
     * Reverse the migrations.
     */
    // public function down(): void
    // {
    //     Schema::dropIfExists('questions');
    // }
};
