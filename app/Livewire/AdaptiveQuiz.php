<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Topic;
use App\Models\Question;
use App\Models\StudentProgress;
use App\Models\QuizResult;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class AdaptiveQuiz extends Component
{
    public $topic, $currentQuestion;
    public $level, $timer;
    public $isFinished = false;
    public $message = '';

    // Logika Sesi
    public $questionCount = 0;
    public $maxQuestions;
    public $history = [];
    public $totalCorrect = 0;
    public $finalScore = 0;

    public function mount(Topic $topic)
    {
        $this->topic = $topic;

        // Mengambil jumlah soal dari settingan Admin
        $this->maxQuestions = $topic->question_count ?? 10;

        $progress = StudentProgress::where('user_id', Auth::id())
            ->where('topic_id', $topic->id)
            ->first();

        $this->level = $progress ? $progress->current_level : 1;
        $this->loadQuestion();
    }

    public function loadQuestion()
    {
        if ($this->questionCount >= $this->maxQuestions) {
            $this->finishQuiz();
            return;
        }

        // Mencari soal berdasarkan level adaptif
        $this->currentQuestion = Question::where('topic_id', $this->topic->id)
            ->where('difficulty_level', $this->level)
            ->inRandomOrder()
            ->first();

        // Fallback: Jika soal di level tersebut habis, ambil soal acak apa saja dari topik ini
        if (!$this->currentQuestion) {
            $this->currentQuestion = Question::where('topic_id', $this->topic->id)
                ->inRandomOrder()
                ->first();
        }

        if (!$this->currentQuestion) {
            $this->isFinished = true;
            return;
        }

        // Ambil timer dari soal atau default berdasarkan level
        $this->timer = $this->currentQuestion->time_limit ?? ($this->level * 60);

        // Emit event ke Alpine.js untuk reset timer di browser
        $this->dispatch('timer-updated', time: $this->timer);
    }

    public function submitAnswer($selectedOption = null)
    {
        if ($this->isFinished) return;

        $this->questionCount++;

        // 1. Normalisasi Jawaban Siswa: stringify, trim, dan paksa ke huruf kecil
        $studentAnswer = $selectedOption ? strtolower(trim((string)$selectedOption)) : null;

        // 2. Normalisasi Jawaban Benar: trim dan paksa ke huruf kecil
        $correctAnswer = strtolower(trim((string)$this->currentQuestion->correct_answer));

        // 3. Bandingkan (Sekarang lebih aman dari perbedaan huruf besar/kecil)
        $isCorrect = ($studentAnswer !== null && $studentAnswer === $correctAnswer);

        // Simpan ke history (gunakan data asli untuk tampilan)
        $this->history[] = [
            'no' => $this->questionCount,
            'pertanyaan' => $this->currentQuestion->question_text,
            'jawaban_siswa' => $selectedOption ?? 'Waktu Habis',
            'jawaban_benar' => $this->currentQuestion->correct_answer,
            'level' => $this->level,
            'is_correct' => $isCorrect,
        ];

        if ($isCorrect) {
            $this->totalCorrect++;
            if ($this->level < 3) $this->level++;
        } else {
            if ($this->level > 1) $this->level--;
        }

        // Update progress level siswa
        StudentProgress::updateOrCreate(
            ['user_id' => Auth::id(), 'topic_id' => $this->topic->id],
            ['current_level' => $this->level]
        );

        $this->loadQuestion();
    }
    public function finishQuiz()
    {
        $this->isFinished = true;

        // Hitung nilai akhir (0-100)
        $this->finalScore = ($this->totalCorrect / $this->maxQuestions) * 100;

        // Simpan hasil ke QuizResult untuk laporan nilai
        QuizResult::create([
            'user_id' => Auth::id(),
            'topic_id' => $this->topic->id,
            'score' => $this->finalScore,
            'total_correct' => $this->totalCorrect,
            'total_questions' => $this->maxQuestions,
        ]);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.adaptive-quiz');
    }
}
