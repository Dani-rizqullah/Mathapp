<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    // Tambahkan semua kolom agar diizinkan masuk ke database
    protected $fillable = [
        'topic_id',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'difficulty_level',
        'time_limit', // Kolom Timer
        'explanation',
    ];

    /**
     * ACCESSOR: Menggabungkan option_a sampai option_d menjadi satu array 'options'.
     * Ini yang membuat @foreach($currentQuestion->options) di Blade bisa berjalan.
     */
    public function getOptionsAttribute()
    {
        return [
            'A' => $this->option_a,
            'B' => $this->option_b,
            'C' => $this->option_c,
            'D' => $this->option_d,
        ];
    }

    /**
     * Relasi: Soal ini milik sebuah Bab (Topic)
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}