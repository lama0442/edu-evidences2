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
        $table->json('evidences_data')->nullable(); // لاستقبال الملاحظات والروابط
        $table->json('strategies')->nullable();     // لاستقبال الاستراتيجيات المختارة
        $table->json('file_paths')->nullable();     // لمسارات الملفات المرفوعة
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
