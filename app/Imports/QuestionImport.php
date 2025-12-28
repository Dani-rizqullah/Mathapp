<?php

namespace App\Imports;

use App\Models\Question;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class QuestionImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $topicId;

    // Terima topic_id dari Filament lewat constructor
    public function __construct($topicId)
    {
        $this->topicId = $topicId;
    }

    public function model(array $row)
    {
        // Validasi: Jika kolom minimal tidak ada, jangan diproses
        if (empty($row['question_text'])) {
            return null;
        }

        return new Question([
            'topic_id'         => $this->topicId, // Gunakan ID yang dipilih di Filament
            'question_text'    => $row['question_text'],
            'option_a'         => $row['option_a'],
            'option_b'         => $row['option_b'],
            'option_c'         => $row['option_c'],
            'option_d'         => $row['option_d'],
            'correct_answer'   => strtolower($row['correct_answer']), // Simpan huruf kecil agar konsisten dengan Select option di form
            'difficulty_level' => $row['difficulty_level'] ?? 'medium',
            'time_limit'       => $row['time_limit'] ?? 60,
            'explanation'      => $row['explanation'] ?? null,
        ]);
    }
}