<?php

namespace App\Filament\Resources\QuizResults\Pages;

use App\Filament\Resources\QuizResults\QuizResultResource;
use Filament\Resources\Pages\CreateRecord;

class CreateQuizResult extends CreateRecord
{
    protected static string $resource = QuizResultResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
