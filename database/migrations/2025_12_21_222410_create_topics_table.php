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
    Schema::create('topics', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('grade_level')->default('10');
        $table->text('description')->nullable();
        $table->integer('sort_order')->default(1);
        $table->integer('passing_grade')->default(70);
        
        // BARU: Admin bisa menentukan jumlah soal per bab
        $table->integer('question_count')->default(10); 
        
        // BARU: Admin bisa menentukan durasi ujian (dalam menit)
        $table->integer('time_limit')->nullable()->comment('Durasi dalam menit'); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};