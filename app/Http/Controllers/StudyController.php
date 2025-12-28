<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudyController extends Controller
{
    public function index(Request $request): View
    {
        $query = Topic::withCount('materials');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Filter berdasarkan kelas user atau input
        if ($request->filled('grade') && $request->grade !== 'all') {
            $query->where('grade_level', $request->grade);
        } else {
            $query->where('grade_level', Auth::user()->grade_level);
        }

        $topics = $query->orderBy('sort_order', 'asc')->paginate(4);
        $topics->appends($request->all());

        return view('study.index', compact('topics'));
    }

    public function show(Topic $topic, $order = null): View|RedirectResponse
    {
        // 1. Ambil semua materi milik topik ini
        $allMaterials = $topic->materials()->orderBy('order', 'asc')->get();

        // 2. KONDISI: Jika Topik belum punya materi sama sekali
        if ($allMaterials->isEmpty()) {
            return view('study.show', [
                'topic' => $topic,
                'currentContent' => null,
                'allMaterials' => collect(),
                'nextContent' => null,
                'prevContent' => null,
                'userProgress' => null,
                'isLastContent' => false,
                'questionCount' => $topic->question_count // Kirim info jumlah soal ke view
            ]);
        }

        // 3. Jika order null, arahkan ke materi pertama
        if (!$order) {
            return redirect()->route('study.show', [$topic->id, $allMaterials->first()->order]);
        }

        // 4. Ambil materi spesifik berdasarkan urutan
        $currentContent = $topic->materials()->where('order', $order)->first();

        if (!$currentContent) {
            return redirect()->route('study.show', [$topic->id, $allMaterials->first()->order]);
        }

        // 5. Navigasi
        $nextContent = $topic->materials()
            ->where('order', '>', $currentContent->order)
            ->orderBy('order', 'asc')
            ->first();

        $prevContent = $topic->materials()
            ->where('order', '<', $currentContent->order)
            ->orderBy('order', 'desc')
            ->first();

        // Cek apakah ini materi terakhir untuk memicu tombol "Uji Kompetensi"
        $isLastContent = ($nextContent === null);

        // 6. Ambil skor tertinggi user (Hanya yang lulus / terbaik)
        $userProgress = $topic->quizResults()
            ->where('user_id', Auth::id())
            ->orderBy('score', 'desc')
            ->first();

        return view('study.show', compact(
            'topic',
            'currentContent',
            'allMaterials',
            'nextContent',
            'prevContent',
            'userProgress',
            'isLastContent'
        ));
    }
}