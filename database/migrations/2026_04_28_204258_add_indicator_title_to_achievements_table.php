<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('achievements', function (Blueprint $table) {
            // إضافة العمود المفقود الذي اشتكت منه قاعدة البيانات
            $table->string('indicator_title')->nullable(); 
        });
    }

    public function down()
    {
        Schema::table('achievements', function (Blueprint $table) {
            // لحذف العمود إذا أردنا التراجع عن الخطوة (احتياطياً)
            $table->dropColumn('indicator_title');
        });
    }
};