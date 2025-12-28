<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudyController;
use App\Livewire\AdaptiveQuiz;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome');

// Tambahkan 'is_user' di sini agar Admin tidak bisa masuk ke halaman ini
Route::middleware(['auth', 'verified', 'is_user'])->group(function () {

    // 1. BERANDA (DASHBOARD) 
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. MATERI PEMBELAJARAN
    Route::get('/study', [StudyController::class, 'index'])->name('study.index');
    Route::get('/study/{topic}/{order?}', [StudyController::class, 'show'])->name('study.show');

    // 3. KUIS ADAPTIF
    Route::get('/quiz/{topic}', AdaptiveQuiz::class)->name('quiz.show');

    // 4. LAPORAN PROGRES
    Route::get('/my-progress', function () {
        $results = \App\Models\QuizResult::where('user_id', Auth::id())
            ->with('topic')
            ->latest()
            ->get();
        return view('progress.report', compact('results'));
    })->name('progress.report');

    // PROFILE
    Route::view('profile', 'profile')->name('profile');
});

require __DIR__ . '/auth.php';