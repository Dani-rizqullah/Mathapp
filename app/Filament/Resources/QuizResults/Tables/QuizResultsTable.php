<?php

namespace App\Filament\Resources\QuizResults\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group; 

class QuizResultsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->groups([
                Group::make('user.name')
                    ->label('Nama Siswa')
                    ->collapsible(), 
            ])
            ->defaultGroup('user.name')
            
            ->defaultSort('created_at', 'desc')

            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable()
                    // Menampilkan grade_level di bawah nama siswa
                    ->description(fn ($record) => "Tingkat: " . ($record->user->grade_level ?? 'Belum Diisi')),

                // Kolom terpisah untuk Kelas/Grade agar bisa difilter
                TextColumn::make('user.grade_level')
                    ->label('Kelas')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('topic.name')
                    ->label('Bab Materi')
                    ->sortable()
                    ->description(fn ($record) => "Percobaan Kuis"),

                TextColumn::make('total_correct')
                    ->label('Benar / Total')
                    ->formatStateUsing(fn ($record) => "{$record->total_correct} / {$record->total_questions}")
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),

                TextColumn::make('score')
                    ->label('Skor')
                    ->badge()
                    ->color(fn ($state) => $state >= 75 ? 'success' : 'danger')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Waktu Selesai')
                    ->dateTime('d/m/Y H:i')
                    ->description(fn ($record) => $record->created_at->diffForHumans())
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('grade_level')
                    ->label('Filter Kelas')
                    ->options([
                        '10' => 'Kelas 10',
                        '11' => 'Kelas 11',
                        '12' => 'Kelas 12',
                    ])
                    // Query untuk memfilter berdasarkan kolom di tabel User
                    ->query(fn ($query, array $data) => 
                        $query->when($data['value'], fn($q) => 
                            $q->whereHas('user', fn($u) => $u->where('grade_level', $data['value']))
                        )
                    ),

                SelectFilter::make('topic_id')
                    ->relationship('topic', 'name')
                    ->label('Filter Bab'),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->label('Hapus Sesi'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}