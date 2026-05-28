<?php

use Illuminate\Database\Migrations\Migration; //laravel migrations
use Illuminate\Database\Schema\Blueprint;  //define table columns
use Illuminate\Support\Facades\Schema;  //create and modify tables  

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Create Student Table
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void   //rollback migration
    {
        Schema::dropIfExists('students');  //drop students if exists
    }
};
