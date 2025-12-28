<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    // Kita hapus parent_id agar tidak bingung. 
    // Struktur hirarkinya adalah: Topic (Bab) -> Material (Sub-Bab)
    protected $fillable = [
        'topic_id',     // Menghubungkan ke Bab di tabel Topics
        'grade_level',  
        'title',        // Judul Sub-Bab
        'description',  // Penjelasan singkat
        'content_type', // Tipe: Video / Teks / PDF
        'content_url',  // Link YouTube atau File
        'order',        // Urutan belajar (1, 2, 3...)
    ];

    /**
     * Relasi: Setiap Materi (Sub-Bab) pasti masuk ke dalam satu Topic (Bab).
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}