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
       Schema::create('table_child', function (Blueprint $table) {
    $table->id();
    $table->string('name');  // اسم الطفل
    $table->string('prenom'); // لقب الطفل
    $table->string('email')->unique();
    $table->string('password');
    $table->string('code_pere'); 
    $table->timestamps();

    $table->foreign('code_pere')
          ->references('code')
          ->on('table_pere')
          ->onDelete('cascade')
          ->onUpdate('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_child');
    }
};
