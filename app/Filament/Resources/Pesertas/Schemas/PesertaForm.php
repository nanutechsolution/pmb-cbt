<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use App\Models\Peserta;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun (Login)')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->formatStateUsing(fn(?Peserta $record) => $record?->user?->name),
                            // HAPUS dehydrated(false)
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->formatStateUsing(fn(?Peserta $record) => $record?->user?->email),
                            // HAPUS dehydrated(false)
                        TextInput::make('password')
                            ->password()
                            // HAPUS dehydrated(false)
                            ->required(fn(string $context): bool => $context === 'create')
                            ->helperText('Kosongkan jika tidak ingin mengubah password pada mode Edit.'),
                    ])->columns(2),

                Section::make('Data Akademik PMB')
                    ->schema([
                        TextInput::make('no_peserta')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('no_hp')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('prodi_1')
                            ->label('Pilihan Prodi 1')
                            ->maxLength(255),
                        TextInput::make('prodi_2')
                            ->label('Pilihan Prodi 2')
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }
}