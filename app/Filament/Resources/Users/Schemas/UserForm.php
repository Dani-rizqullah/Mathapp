<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Nama Siswa: Tetap bisa diubah untuk memperbaiki typo
                TextInput::make('name')
                    ->label('Nama Lengkap Siswa')
                    ->required()
                    ->maxLength(255),

                // Email: Kita buat Disabled (Hanya Baca) agar Admin tidak bisa mengubah kredensial login siswa
                TextInput::make('email')
                    ->label('Alamat Email')
                    ->email()
                    ->disabled() 
                    ->helperText('Email siswa tidak dapat diubah oleh Admin.'),

                // Password: Kita sembunyikan sepenuhnya jika tujuannya hanya monitoring & koreksi kelas
                // Namun jika ingin tetap ada, pastikan hanya untuk konteks 'create'
                TextInput::make('password')
                    ->label('Kata Sandi Baru')
                    ->password()
                    ->hidden(fn (string $context): bool => $context === 'edit') // Sembunyikan saat edit
                    ->dehydrated(fn ($state) => filled($state)),

                // Grade Level: Inilah yang paling penting untuk bisa diubah oleh Admin/Guru
                Select::make('grade_level')
                    ->label('Tingkat Kelas')
                    ->options([
                        '10' => 'Kelas 10',
                        '11' => 'Kelas 11',
                        '12' => 'Kelas 12',
                    ])
                    ->native(false)
                    ->placeholder('Koreksi tingkat kelas siswa di sini'),

                // Is Admin: Kita sembunyikan field ini agar Admin biasa tidak bisa 
                // menaikkan status siswa menjadi Admin (Hanya Super Admin yang bisa lewat Database/Code)
                Toggle::make('is_admin')
                    ->label('Akses Administrator')
                    ->disabled() // Tidak bisa diubah lewat form ini
                    ->dehydrated(false) // Data tidak akan dikirim ke database
                    ->hidden(), // Benar-benar disembunyikan dari tampilan
            ]);
    }
}