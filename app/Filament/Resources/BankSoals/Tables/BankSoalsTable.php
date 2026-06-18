<?php

namespace App\Filament\Resources\BankSoals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BankSoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subKategoriSoal.nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('pertanyaan')
                    ->html()
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('tipe_soal')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pg' => 'success',
                        'essay' => 'warning',
                    })
                    ->formatStateUsing(fn(string $state): string => strtoupper($state)),
                TextColumn::make('tingkat_kesulitan')
                    ->sortable()
                    ->formatStateUsing(fn(int $state): string => match ($state) {
                        1 => 'Mudah',
                        2 => 'Sedang',
                        3 => 'Sulit',
                        default => 'Unknown',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('sub_kategori_soal_id')
                    ->relationship('subKategoriSoal', 'nama')
                    ->label('Sub Kategori'),
                SelectFilter::make('tipe_soal')
                    ->options([
                        'pg' => 'Pilihan Ganda',
                        'essay' => 'Essay',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
