<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class QuestionTemplateExport implements FromArray, WithHeadings
{
    // app/Exports/QuestionTemplateExport.php

    public function headings(): array
    {
        return [
            'question_text',
            'option_a',
            'option_b',
            'option_c',
            'option_d',
            'correct_answer',
            'difficulty_level',
            'time_limit', // Tambahkan ini
            'explanation'
        ];
    }

    public function array(): array
    {
        return [
            [
                'Berapakah hasil dari 15 + 25?',
                '30',
                '35',
                '40',
                '45',
                'c',
                'easy',
                '60', // Contoh 60 detik
                'Penjumlahan dasar 15 dan 25 menghasilkan 40.'
            ]
        ];
    }
}
