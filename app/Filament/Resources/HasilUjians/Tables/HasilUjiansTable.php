<?php

namespace App\Filament\Resources\HasilUjians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HasilUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ujianSesi.peserta.no_peserta')
                    ->label('No. Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ujianSesi.peserta.user.name')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ujianSesi.jadwalUjian.nama_jadwal')
                    ->label('Jadwal Ujian')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total_nilai')
                    ->label('Nilai Akhir')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('ujianSesi.waktu_selesai')
                    ->label('Waktu Selesai (Submit)')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('jadwal_ujian_id')
                    ->relationship('ujianSesi.jadwalUjian', 'nama_jadwal')
                    ->label('Filter Berdasarkan Jadwal'),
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
