<?php

namespace App\Filament\Resources\SubKategoriSoals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubKategoriSoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('kategori_soal_id')
                            ->relationship('kategoriSoal', 'nama')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255),
                    ])
            ]);
    }
}
