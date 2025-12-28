<?php

namespace App\Filament\Resources\Topics\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction; // Tambahkan ini agar bisa hapus satuan
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter; // Untuk filter kelas

class TopicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan Bab')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama Bab')
                    ->searchable(),

                // Menampilkan badge kelas agar mudah membedakan materi
                TextColumn::make('grade_level')
                    ->label('Kelas')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '10' => 'info',
                        '11' => 'warning',
                        '12' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('question_count')
                    ->label('Jml Soal')
                    ->alignCenter(),

                TextColumn::make('passing_grade')
                    ->label('Kriteria Lulus')
                    ->suffix('%')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                // Menambahkan filter agar admin bisa melihat bab per kelas saja
                SelectFilter::make('grade_level')
                    ->label('Tingkat Kelas')
                    ->options([
                        '10' => 'Kelas 10',
                        '11' => 'Kelas 11',
                        '12' => 'Kelas 12',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(), // Muncul di baris tabel (klik kanan/titik tiga)
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}