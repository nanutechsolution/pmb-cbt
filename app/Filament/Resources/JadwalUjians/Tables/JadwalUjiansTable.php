<?php

namespace App\Filament\Resources\JadwalUjians\Tables;

use App\Models\JadwalUjian;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JadwalUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_jadwal')
                    ->searchable()
                    ->sortable()
                    ->description(fn(JadwalUjian $record): string => $record->paketUjian->nama_paket ?? '-'),
                TextColumn::make('waktu_mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('waktu_selesai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('durasi')
                    ->numeric()
                    ->suffix(' Mnt')
                    ->sortable(),
                TextColumn::make('pin')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->getStateUsing(function (JadwalUjian $record) {
                        $now = now();
                        if ($now->lt($record->waktu_mulai)) return 'Belum Mulai';
                        if ($now->between($record->waktu_mulai, $record->waktu_selesai)) return 'Berlangsung';
                        return 'Selesai';
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'Belum Mulai' => 'gray',
                        'Berlangsung' => 'success',
                        'Selesai' => 'danger',
                    }),
            ])
            ->filters([
                //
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
