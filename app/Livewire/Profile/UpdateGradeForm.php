<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdateGradeForm extends Component
{
    public string $grade_level;

    public function mount()
    {
        // Ambil dari database, jika null default ke '10'
        $this->grade_level = Auth::user()->grade_level ?? '10';
    }

    public function updateGrade()
    {
        $this->validate([
            'grade_level' => ['required', 'in:10,11,12'],
        ]);

        // Simpan ke database
        Auth::user()->update([
            'grade_level' => $this->grade_level,
        ]);

        // 1. Kirim event khusus untuk memicu notifikasi "Berhasil disimpan"
        $this->dispatch('grade-updated'); 

        // 2. Kirim event umum (jika ada komponen lain yang mendengarkan perubahan profil)
        $this->dispatch('profile-updated'); 

        // 3. Optional: flash session untuk backup
        session()->flash('status', 'grade-updated');
    }

    public function render()
    {
        return view('livewire.profile.update-grade-form');
    }
}