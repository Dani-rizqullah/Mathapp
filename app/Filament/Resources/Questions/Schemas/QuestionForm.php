<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Baris Atas: Menggunakan columns(3) untuk Bab, Kesulitan, dan Waktu
                Select::make('topic_id')
                    ->relationship('topic', 'name')
                    ->label('Pilih Bab (Topic)')
                    ->required()
                    ->preload(),

                Select::make('difficulty_level')
                    ->label('Tingkat Kesulitan')
                    ->options([
                        'easy' => 'Mudah (Level 1)',
                        'medium' => 'Sedang (Level 2)',
                        'hard' => 'Sulit (Level 3)',
                    ])
                    ->required(),

                TextInput::make('time_limit')
                    ->label('Batas Waktu')
                    ->numeric()
                    ->default(60)
                    ->suffix('detik')
                    ->required(),

                // Pertanyaan (Akan otomatis mengambil full width jika tidak diatur kolomnya)
                RichEditor::make('question_text')
                    ->label('Pertanyaan')
                    ->required()
                    ->columnSpanFull(),

                // Pilihan Jawaban
                TextInput::make('option_a')->label('Pilihan A')->required()->prefix('A'),
                TextInput::make('option_b')->label('Pilihan B')->required()->prefix('B'),
                TextInput::make('option_c')->label('Pilihan C')->required()->prefix('C'),
                TextInput::make('option_d')->label('Pilihan D')->required()->prefix('D'),

                // Kunci Jawaban
                Select::make('correct_answer')
                    ->label('Jawaban Benar')
                    ->options([
                        'a' => 'A',
                        'b' => 'B',
                        'c' => 'C',
                        'd' => 'D',
                    ])
                    ->required(),

                RichEditor::make('explanation')
                    ->label('Penjelasan (Opsional)')
                    ->columnSpanFull(),
            ])
            ->columns(2); // Mengatur grid default menjadi 2 kolom untuk seluruh form
    }
}