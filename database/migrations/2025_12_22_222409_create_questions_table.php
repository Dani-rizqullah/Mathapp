<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');
            $table->string('correct_answer'); // a, b, c, atau d
            $table->integer('time_limit')->default(60); // Detik
            $table->string('difficulty_level')->default('easy'); // Ubah ke string agar cocok dengan Select Filament kita
            $table->text('explanation')->nullable(); // Tambahkan ini agar sinkron dengan model/import kita
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};