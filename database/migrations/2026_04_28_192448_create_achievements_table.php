<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('achievements', function (Blueprint $table) {
        $table->id();
        $table->string('teacher_name');
        $table->string('school')->nullable();
        $table->string('subject')->nullable();
        $table->string('rank')->nullable(); 
        $table->string('indicator_title')->nullable(); 
        $table->json('evidences_data')->nullable(); 
        $table->json('strategies')->nullable();    
        $table->json('file_paths')->nullable();   
        $table->text('evidence_link')->nullable(); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
