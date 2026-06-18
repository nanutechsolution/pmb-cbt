<?php

namespace App\Filament\Resources\JadwalUjians\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JadwalUjianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('paket_ujian_id')
                            ->relationship('paketUjian', 'nama_paket')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),
                        TextInput::make('nama_jadwal')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        DateTimePicker::make('waktu_mulai')
                            ->required(),
                        DateTimePicker::make('waktu_selesai')
                            ->required(),
                        TextInput::make('durasi')
                            ->required()
                            ->numeric()
                            ->suffix('Menit')
                            ->helperText('Lama ujian peserta (Contoh: 90)'),
                        TextInput::make('pin')
                            ->maxLength(255)
                            ->helperText('Kosongkan jika tidak butuh PIN ujian'),
                    ])->columns(2)
            ]);
    }
}
