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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->onDelete('cascade');
            $table->string('grade_level')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('body_text')->nullable(); // Untuk materi teks panjang
            $table->string('content_type')->default('video'); // video, text, pdf
            $table->string('content_url')->nullable();
            $table->integer('order')->default(1); // Urutan belajar dalam bab
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
