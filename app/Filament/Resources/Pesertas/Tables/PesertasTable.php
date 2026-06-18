<?php

namespace App\Filament\Resources\Pesertas\Tables;

use App\Models\Peserta;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class PesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_peserta')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('prodi_1')
                    ->label('Prodi Utama')
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Akun'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, Peserta $record): array {
                        // Mengisi form Edit dengan data relasi User
                        $data['name'] = $record->user->name;
                        $data['email'] = $record->user->email;
                        return $data;
                    })
                    ->using(function (Peserta $record, array $data): Peserta {
                        // 1. Update data User (name, email, password)
                        $userData = [
                            'name' => $data['name'],
                            'email' => $data['email'],
                        ];

                        if (!empty($data['password'])) {
                            $userData['password'] = Hash::make($data['password']);
                        }

                        $record->user->update($userData);

                        // 2. Update data Peserta
                        $record->update([
                            'no_peserta' => $data['no_peserta'],
                            'no_hp' => $data['no_hp'],
                            'prodi_1' => $data['prodi_1'],
                            'prodi_2' => $data['prodi_2'],
                            'is_active' => $data['is_active'],
                        ]);

                        return $record;
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
