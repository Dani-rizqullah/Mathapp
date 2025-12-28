<?php

namespace App\Filament\Resources\QuizResults\Pages;

use App\Filament\Resources\QuizResults\QuizResultResource;
use App\Filament\Resources\QuizResults\Widgets\QuizResultStats; // Sudah diperbaiki
use App\Filament\Resources\QuizResults\Widgets\QuizTopicChart; // Sudah diperbaiki
use Filament\Resources\Pages\ListRecords;

class ListQuizResults extends ListRecords
{
    protected static string $resource = QuizResultResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            QuizResultStats::class,
            QuizTopicChart::class,
        ];
    }
}