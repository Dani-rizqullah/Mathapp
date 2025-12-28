<?php

namespace App\Filament\Resources\QuizResults;

use App\Filament\Resources\QuizResults\Pages\CreateQuizResult;
use App\Filament\Resources\QuizResults\Pages\EditQuizResult;
use App\Filament\Resources\QuizResults\Pages\ListQuizResults;
use App\Filament\Resources\QuizResults\Schemas\QuizResultForm;
use App\Filament\Resources\QuizResults\Tables\QuizResultsTable;
use App\Filament\Resources\QuizResults\Widgets\QuizResultStats;
use App\Filament\Resources\QuizResults\Widgets\QuizTopicChart;
use App\Models\QuizResult;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QuizResultResource extends Resource
{
    protected static ?string $model = QuizResult::class;

    // ICON: Menggunakan grafik batang (ChartBar) untuk Laporan
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    // GROUP: Membuat grup baru khusus Laporan
    protected static string|\UnitEnum|null $navigationGroup = 'Laporan Siswa';

    // SORT: Urutan pertama di grup Laporan
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'score';

    protected static ?string $navigationLabel = 'Laporan Nilai';
    protected static ?string $pluralModelLabel = 'Laporan Nilai';

    public static function form(Schema $schema): Schema
    {
        return QuizResultForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuizResultsTable::configure($table);
    }

    public static function getWidgets(): array
    {
        return [
            QuizResultStats::class,
            QuizTopicChart::class,
        ];
    }

    public static function getHeaderWidgetsColumns(): int | array
    {
        return [
            'default' => 1,
            'md' => 2,
            'lg' => 3,
        ];
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuizResults::route('/'),
            'create' => CreateQuizResult::route('/create'),
            'edit' => EditQuizResult::route('/{record}/edit'),
        ];
    }
}