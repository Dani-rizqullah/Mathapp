<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Hitung statistik berdasarkan filter kelas user
        $stats = [
            'total_materi' => Material::where('grade_level', $user->grade_level)->count(),
            'kuis_selesai' => QuizResult::where('user_id', $user->id)->count(),
            'rata_rata'    => QuizResult::where('user_id', $user->id)->avg('score') ?? 0,
        ];

        // 2. Ambil materi terbaru berdasarkan kelas user (Variabel yang tadi hilang)
        $recentMaterials = Material::where('grade_level', $user->grade_level)
            ->with('topic') // Mengambil data Bab terkait agar tidak error di Blade
            ->latest()
            ->take(3) // Ambil 3 saja untuk tampilan dashboard
            ->get();

        // 3. Kirim kedua variabel ke view
        return view('dashboard', compact('stats', 'recentMaterials'));
    }
}