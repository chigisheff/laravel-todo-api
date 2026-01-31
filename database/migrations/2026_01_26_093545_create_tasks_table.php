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
     Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('title');          // обязательно
        $table->text('description')->nullable();  // может быть пустым
        $table->string('status')->default('pending'); // pending / completed / cancelled и т.д.
        $table->timestamps();
        $table->softDeletes(); 
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
