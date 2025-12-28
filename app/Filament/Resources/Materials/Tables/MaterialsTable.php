<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order')
                    ->label('No')
                    ->sortable()
                    ->width('50px'),

                TextColumn::make('title')
                    ->label('Judul Materi')
                    ->searchable()
                    ->description(fn ($record) => $record->topic->name), // Menampilkan nama Bab di bawah judul

                TextColumn::make('content_type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'video' => 'danger',  // Merah (YouTube)
                        'pdf'   => 'warning', // Kuning (PDF/Drive)
                        'audio' => 'success', // Hijau
                        'text'  => 'gray',    // Abu-abu
                    })
                    ->formatStateUsing(fn (string $state) => strtoupper($state)),

                TextColumn::make('grade_level')
                    ->label('Kelas')
                    ->formatStateUsing(fn ($state) => "Kelas $state"),
            ])
            ->defaultSort('order', 'asc') // Urutkan materi otomatis
            ->filters([
                SelectFilter::make('topic_id')
                    ->label('Filter Bab')
                    ->relationship('topic', 'name'),
                
                SelectFilter::make('content_type')
                    ->label('Filter Tipe Konten')
                    ->options([
                        'video' => 'Video',
                        'pdf' => 'PDF',
                        'text' => 'Teks',
                    ]),
            ])
            ->actions([
                // Tambahkan action di sini jika perlu
            ]);
    }
}