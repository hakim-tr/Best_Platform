<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_progress', function (Blueprint $table) {
            $table->id();
            $table->string('child_name')->nullable();   // يمكن يكون فارغ
            $table->string('prenom')->nullable();
            $table->string('email')->nullable()->unique();   // email optional
            $table->string('password')->nullable();  // password optional
            $table->enum('level', ['سهل', 'متوسط', 'جيد'])->default('سهل');
            $table->integer('question_index')->default(1);
            $table->integer('score')->default(0);
            $table->string('code_pere')->nullable();  // optional

            // علاقة مع الأب
            $table->unsignedBigInteger('parent_id')->nullable();

            // مفتاح خارجي لجدول الأب
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('table_pere')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_progress');
    }
};
