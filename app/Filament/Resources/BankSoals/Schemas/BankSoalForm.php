<?php

namespace App\Filament\Resources\BankSoals\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BankSoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Soal')
                    ->schema([
                        Select::make('sub_kategori_soal_id')
                            ->relationship('subKategoriSoal', 'nama')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('tipe_soal')
                            ->options([
                                'pg' => 'Pilihan Ganda',
                                'essay' => 'Essay',
                            ])
                            ->required()
                            ->default('pg')
                            ->live(),
                        Select::make('tingkat_kesulitan')
                            ->options([
                                1 => 'Mudah',
                                2 => 'Sedang',
                                3 => 'Sulit',
                            ])
                            ->required()
                            ->default(1),
                        RichEditor::make('pertanyaan')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDirectory('soal_images'),
                    ])->columns(3),

                Section::make('Pilihan Jawaban')
                    ->schema([
                        Repeater::make('pilihanJawabans')
                            ->relationship()
                            ->schema([
                                RichEditor::make('teks_pilihan')
                                    ->required()
                                    ->columnSpanFull()
                                    ->disableToolbarButtons(['attachFiles']),
                                Toggle::make('is_benar')
                                    ->label('Jawaban Benar?'),
                                TextInput::make('poin')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(4)
                            ->reorderable(false)
                            ->columnSpanFull(),
                    ])
                    ->hidden(fn(Get $get): bool => $get('tipe_soal') === 'essay'),
            ]);
    }
}
