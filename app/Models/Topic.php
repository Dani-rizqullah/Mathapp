<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'grade_level', 
        'description', 
        'sort_order', 
        'passing_grade',
        'question_count' // Ditambahkan agar Admin bisa mengatur jumlah soal
    ];

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class)->orderBy('order', 'asc');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function quizResults(): HasMany
    {
        return $this->hasMany(QuizResult::class);

    }

    
}