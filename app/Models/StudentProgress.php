<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProgress extends Model
{
    // Nama tabel disesuaikan (biasanya jamak, tapi jika di migration kamu buat tunggal, ini sudah benar)
    protected $table = 'student_progress';

    protected $fillable = [
        'user_id', 
        'topic_id',     // Mencatat dia sedang di Bab apa
        'material_id',  // TAMBAHKAN INI: Mencatat dia sedang di Sub-bab mana
        'is_completed', // Status selesai materi tersebut
        'last_score'    // Tambahkan ini jika ingin mencatat skor pre-test terakhir di bab ini
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    // TAMBAHKAN RELASI KE MATERIAL
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}