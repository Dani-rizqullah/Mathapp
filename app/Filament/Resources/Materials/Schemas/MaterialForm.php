<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Support\Facades\Storage;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. Pemilihan Bab (Topic)
                Select::make('topic_id')
                    ->relationship('topic', 'name')
                    ->label('Pilih Bab (Topic)')
                    ->required()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if ($state) {
                            $latestOrder = \App\Models\Material::where('topic_id', $state)->max('order');
                            $set('order', $latestOrder + 1);
                        }
                    }),

                TextInput::make('title')
                    ->label('Judul Materi')
                    ->required()
                    ->placeholder('Contoh: Dasar-dasar Trigonometri'),

                // 2. Urutan Materi
                TextInput::make('order')
                    ->label('Urutan Materi Ke-')
                    ->numeric()
                    ->required()
                    ->unique(
                        table: 'materials',
                        column: 'order',
                        ignorable: fn($record) => $record,
                        modifyRuleUsing: fn (Unique $rule, $get) => $rule->where('topic_id', $get('topic_id'))
                    )
                    ->helperText('Angka urutan dalam bab ini.'),

                Select::make('grade_level')
                    ->label('Tingkat Kelas (SMA)')
                    ->options(['10' => 'Kelas 10', '11' => 'Kelas 11', '12' => 'Kelas 12'])
                    ->required(),

                // 3. Tipe Konten
                Select::make('content_type')
                    ->label('Tipe Konten')
                    ->options([
                        'video' => 'Video (YouTube URL)',
                        'pdf'   => 'Dokumen (Google Drive / Link PDF)',
                        'audio' => 'Audio (Upload File MP3)',
                        'text'  => 'Teks Saja (Tanpa Media Luar)',
                    ])
                    ->required()
                    ->live(),

                // 4. INPUT DINAMIS
                
                // INPUT UNTUK VIDEO & PDF (TEXT)
                TextInput::make('content_url_link') // Nama sementara agar tidak bentrok
                    ->label(fn($get) => $get('content_type') === 'video' ? 'Link YouTube' : 'Link Google Drive (PDF)')
                    ->placeholder('https://...')
                    ->visible(fn($get) => in_array($get('content_type'), ['video', 'pdf']))
                    ->required(fn($get) => in_array($get('content_type'), ['video', 'pdf']))
                    // Ambil data dari kolom asli 'content_url' saat load
                    ->formatStateUsing(fn ($record, $get) => in_array($get('content_type'), ['video', 'pdf']) ? $record?->content_url : null)
                    // Simpan kembali ke kolom 'content_url' saat save
                    ->dehydrateStateUsing(fn ($state) => $state)
                    ->statePath('content_url') 
                    ->columnSpanFull(),

                // INPUT UNTUK AUDIO (UPLOAD)
                FileUpload::make('content_url_upload') // Nama sementara agar tidak bentrok
                    ->label('Upload File Audio (MP3)')
                    ->directory('materials/audio')
                    ->visibility('public')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/x-wav'])
                    ->maxSize(10240)
                    ->visible(fn($get) => $get('content_type') === 'audio')
                    ->required(fn($get) => $get('content_type') === 'audio')
                    // Ambil data dari kolom asli 'content_url' saat load
                    ->formatStateUsing(fn ($record, $get) => $get('content_type') === 'audio' ? $record?->content_url : null)
                    // Simpan kembali ke kolom 'content_url' saat save
                    ->dehydrateStateUsing(fn ($state) => $state)
                    ->statePath('content_url')
                    ->columnSpanFull(),

                // 5. Penjelasan Utama
                RichEditor::make('description')
                    ->label('Isi Materi / Penjelasan Tekstual')
                    ->helperText('Gunakan $$ rumus $$ untuk matematika.')
                    ->columnSpanFull()
                    ->required(),
            ])
            ->columns(2);
    }
}