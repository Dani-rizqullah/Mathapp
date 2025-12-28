<?php

namespace App\Filament\Resources\Questions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;

class QuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('topic.name')
                    ->label('Bab')
                    ->sortable(),

                TextColumn::make('question_text')
                    ->label('Pertanyaan')
                    ->html() // Agar format dari RichEditor muncul
                    ->limit(50),

                TextColumn::make('difficulty_level')
                    ->label('Kesulitan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'easy' => 'success',
                        'medium' => 'warning',
                        'hard' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('correct_answer')
                    ->label('Kunci')
                    ->formatStateUsing(fn ($state) => strtoupper($state)),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}