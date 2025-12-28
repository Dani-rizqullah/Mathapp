<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class GradeSelectionModal extends Component
{
    public $showModal = false;

    public function mount()
    {
        // Cek apakah user sudah login dan apakah grade_level masih kosong
        if (Auth::check() && is_null(Auth::user()->grade_level)) {
            $this->showModal = true;
        }
    }

    public function setGrade($level)
    {
        $user = Auth::user();
        
        // Update level kelas user
        $user->update([
            'grade_level' => $level
        ]);

        $this->showModal = false;

        // Berikan notifikasi sukses (opsional)
        session()->flash('message', 'Berhasil memilih Kelas ' . $level);

        // Redirect ke halaman materi agar filter langsung bekerja
        return redirect()->route('study.index');
    }

    public function render()
    {
        return view('livewire.grade-selection-modal');
    }
}