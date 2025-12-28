<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'grade_level', // Tambahkan ini agar sistem bisa menyimpan pilihan kelas siswa
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Menentukan siapa saja yang boleh masuk ke Panel Admin Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Hanya user yang memiliki nilai is_admin true yang bisa masuk ke Filament
        return (bool) $this->is_admin;
    }
    /**
     * Relasi ke hasil kuis siswa (Satu user punya banyak hasil kuis)
     */
    public function quizResults(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(QuizResult::class);
    }

    /**
     * Relasi ke progres materi (Untuk fitur centang hijau nanti)
     */
    public function completedMaterials(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'material_user')->withTimestamps();
    }
}
