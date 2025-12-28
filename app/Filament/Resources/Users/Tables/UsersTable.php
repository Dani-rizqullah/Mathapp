<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
// Namespace Action v4 yang benar
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // Monitoring: Hanya tampilkan user yang bukan admin
            ->modifyQueryUsing(fn (Builder $query) => $query->where('is_admin', false))
            
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Alamat Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('grade_level')
                    ->label('Tingkatan')
                    ->badge()
                    ->color(fn (string|null $state): string => match ($state) {
                        '10' => 'info',
                        '11' => 'warning',
                        '12' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string|null $state) => $state ? "Kelas {$state}" : 'Belum Pilih')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tgl Bergabung')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('grade_level')
                    ->label('Filter Kelas')
                    ->options([
                        '10' => 'Kelas 10',
                        '11' => 'Kelas 11',
                        '12' => 'Kelas 12',
                    ]),
            ])
            /**
             * DI FILAMENT v4:
             * Gunakan recordActions() untuk tombol di setiap baris
             * Gunakan toolbarActions() untuk tombol di atas tabel
             */
            ->recordActions([
                EditAction::make()
                    ->label('Monitor Siswa')
                    ->modalHeading('Sesuaikan Data Siswa'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}