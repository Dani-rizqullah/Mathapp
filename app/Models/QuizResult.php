<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topic_id',
        'score',
        'total_correct',
        'total_questions',
        'details',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * LOGIKA LEVEL: Mendapatkan Nama Level berdasarkan skor
     */
    public function getLevelNameAttribute(): string
    {
        return match (true) {
            $this->score >= 90 => 'Master',
            $this->score >= 75 => 'Unggul',
            $this->score >= 60 => 'Cukup',
            default => 'Perlu Belajar',
        };
    }

    /**
     * LOGIKA WARNA: Mendapatkan warna Tailwind berdasarkan skor
     */
    public function getLevelColorAttribute(): string
    {
        return match (true) {
            $this->score >= 90 => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 border-indigo-200',
            $this->score >= 75 => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 border-emerald-200',
            $this->score >= 60 => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300 border-amber-200',
            default => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300 border-rose-200',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}