<?php

namespace App\Filament\Resources\Topics\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. Nama Bab
                TextInput::make('name')
                    ->label('Nama Bab')
                    ->required()
                    ->placeholder('Contoh: Aljabar Dasar'),

                // 2. Pilih Kelas
                Select::make('grade_level')
                    ->label('Tingkat Kelas')
                    ->options([
                        '10' => 'Kelas 10',
                        '11' => 'Kelas 11',
                        '12' => 'Kelas 12',
                    ])
                    ->required()
                    ->default('10')
                    ->native(false),

                // 3. Urutan
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->required()
                    ->numeric()
                    ->default(1),

                // 4. Standar Lulus
                TextInput::make('passing_grade')
                    ->label('Kriteria Kelulusan (%)')
                    ->required()
                    ->numeric()
                    ->default(75)
                    ->suffix('%'),

                // 5. JUMLAH SOAL (Yang ditentukan Admin)
                TextInput::make('question_count')
                    ->label('Jumlah Soal Ujian')
                    ->required()
                    ->numeric()
                    ->default(10)
                    ->minValue(1)
                    ->helperText('Banyaknya soal yang akan diacak untuk siswa.'),

                // 6. Deskripsi
                Textarea::make('description')
                    ->label('Deskripsi Bab')
                    ->columnSpanFull()
                    ->placeholder('Masukkan penjelasan singkat mengenai bab ini...'),
            ]);
    }
}