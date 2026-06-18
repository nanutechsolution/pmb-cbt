<?php

namespace App\Filament\Resources\HasilUjians\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HasilUjianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Riwayat Ujian')
                    ->schema([
                        TextInput::make('ujianSesi.peserta.user.name')
                            ->label('Nama Lengkap')
                            ->disabled(),
                        TextInput::make('ujianSesi.peserta.no_peserta')
                            ->label('No. Pendaftaran')
                            ->disabled(),
                        TextInput::make('ujianSesi.jadwalUjian.nama_jadwal')
                            ->label('Nama Ujian')
                            ->disabled()
                            ->columnSpanFull(),
                        TextInput::make('total_nilai')
                            ->label('Skor Akhir')
                            ->numeric()
                            ->disabled(),
                        TextInput::make('status_lulus')
                            ->label('Status Kelulusan')
                            ->disabled(),
                    ])->columns(2)
            ]);
    }
}
