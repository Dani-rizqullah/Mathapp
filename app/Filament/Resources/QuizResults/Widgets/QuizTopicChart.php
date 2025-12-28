<?php

namespace App\Filament\Resources\QuizResults\Widgets;

use App\Models\Topic;
use Filament\Widgets\ChartWidget;

class QuizTopicChart extends ChartWidget
{
    // Hapus kata 'static' di sini
    protected ?string $heading = 'Rata-rata Skor Per Bab';
    
    protected ?string $pollingInterval = '15s';

    // HAPUS kata 'static' di sini juga agar tidak error
    protected ?string $maxHeight = '250px'; 

    protected int | string | array $columnSpan = [
        'md' => 2,
        'lg' => 2,
    ];

    protected function getData(): array
    {
        $data = Topic::withAvg('quizResults', 'score')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Skor Rata-rata',
                    'data' => $data->pluck('quiz_results_avg_score')->map(fn($avg) => round($avg ?? 0, 1)),
                    'backgroundColor' => [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                    ],
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $data->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false, 
            'scales' => [
                'y' => [
                    'min' => 0,
                    'max' => 100,
                    'ticks' => [
                        'stepSize' => 25,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }
}