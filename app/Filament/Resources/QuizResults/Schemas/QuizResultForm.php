<?php

namespace App\Filament\Resources\QuizResults\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class QuizResultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Menampilkan nama siswa, bukan cuma ID angka
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Nama Siswa')
                    ->disabled(), // Supaya tidak bisa diubah

                // Menampilkan nama Bab
                Select::make('topic_id')
                    ->relationship('topic', 'name')
                    ->label('Bab Materi')
                    ->disabled(),

                // Menampilkan Skor
                TextInput::make('score')
                    ->label('Nilai Akhir')
                    ->numeric()
                    ->disabled(),

                // Menampilkan detail (jika ada data JSON/teks)
                TextInput::make('total_correct')
                    ->label('Jumlah Jawaban Benar')
                    ->disabled()
                    ->suffix(' Soal'),
            ]);
    }
}
