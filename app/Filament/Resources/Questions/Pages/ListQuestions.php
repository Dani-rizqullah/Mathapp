<?php

namespace App\Filament\Resources\Questions\Pages;

use App\Exports\QuestionTemplateExport;
use App\Filament\Resources\Questions\QuestionResource;
use App\Imports\QuestionImport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\CreateAction;
use Filament\Actions\Action; 
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListQuestions extends ListRecords
{
    protected static string $resource = QuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // 1. Tombol Download Template
            Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->action(function () {
                    // Kita panggil class Export yang sudah kita bahas sebelumnya
                    return Excel::download(
                        new QuestionTemplateExport, 
                        'template-soal-matematika.xlsx'
                    );
                }),

            // 2. Tombol Import Excel
            Action::make('importExcel')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    Select::make('topic_id')
                        ->relationship('topic', 'name')
                        ->label('Pilih Bab')
                        ->required()
                        ->preload(),
                    FileUpload::make('file_excel')
                        ->label('Upload File Excel')
                        ->disk('public')
                        ->required(),
                ])
                ->action(function (array $data) {
                    try {
                        Excel::import(
                            new QuestionImport($data['topic_id']), 
                            storage_path('app/public/' . $data['file_excel'])
                        );

                        Notification::make()
                            ->title('Import Berhasil')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import Gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            // 3. Tombol Tambah Manual (Bawaan)
            CreateAction::make(),
        ];
    }
}