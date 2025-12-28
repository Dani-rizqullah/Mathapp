<?php

namespace App\Filament\Resources\QuizResults\Widgets; // Pastikan 'QuizResults'

use App\Models\QuizResult;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuizResultStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Sesi', QuizResult::count())
                ->description('Kuis dikerjakan')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),
                
            Stat::make('Rata-rata Skor', round(QuizResult::avg('score') ?? 0, 1))
                ->description('Performa kelas')
                ->color('success'),

            Stat::make('Lulus', QuizResult::where('score', '>=', 75)->count())
                ->description('Skor di atas 75')
                ->color('primary'),
        ];
    }
}