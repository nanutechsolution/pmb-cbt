<?php

namespace App\Filament\Resources\JadwalUjians\RelationManagers;

use App\Models\JadwalUjianPeserta;
use App\Models\Peserta;
use Filament\Actions\Action;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JadwalUjianPesertasRelationManager extends RelationManager
{
    protected static string $relationship = 'jadwalUjianPesertas';

    protected static ?string $title = 'Peserta Terdaftar di Jadwal Ini';
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('peserta_id')
                    ->label('Pilih Peserta')
                    ->relationship('peserta', 'no_peserta')
                    ->getOptionLabelFromRecordUsing(fn($record) => $record->no_peserta . ' - ' . ($record->user->name ?? ''))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('peserta.no_peserta')
            ->columns([
                TextColumn::make('peserta.no_peserta')
                    ->label('No. Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('peserta.user.name')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('peserta.prodi_1')
                    ->label('Prodi Pilihan 1')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tgl Ditambahkan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Manual')
                    ->icon('heroicon-o-plus'),
                AssociateAction::make(),
                Action::make('generateMassal')
                    ->label('Generate Peserta Massal')
                    ->icon('heroicon-o-user-group')
                    ->color('success')
                    ->schema([
                        Select::make('prodi')
                            ->label('Filter Berdasarkan Prodi 1')
                            ->helperText('Kosongkan jika ingin memasukkan SEMUA peserta aktif ke jadwal ini.')
                            ->options(function () {
                                return Peserta::whereNotNull('prodi_1')
                                    ->select('prodi_1')
                                    ->distinct()
                                    ->pluck('prodi_1', 'prodi_1')
                                    ->toArray();
                            })
                            ->searchable(),
                    ])
                    ->action(function (array $data, $livewire): void {
                        $jadwalId = $livewire->ownerRecord->id;

                        // Query peserta yang aktif
                        $query = Peserta::where('is_active', true);

                        // Filter prodi jika dipilih
                        if (!empty($data['prodi'])) {
                            $query->where('prodi_1', $data['prodi']);
                        }

                        $pesertas = $query->get();
                        $count = 0;

                        foreach ($pesertas as $peserta) {
                            // Cek apakah peserta sudah ada di jadwal ini agar tidak duplikat
                            $exists = JadwalUjianPeserta::where('jadwal_ujian_id', $jadwalId)
                                ->where('peserta_id', $peserta->id)
                                ->exists();

                            if (!$exists) {
                                JadwalUjianPeserta::create([
                                    'jadwal_ujian_id' => $jadwalId,
                                    'peserta_id' => $peserta->id,
                                ]);
                                $count++;
                            }
                        }

                        Notification::make()
                            ->title('Generate Berhasil')
                            ->body("Sebanyak {$count} peserta baru berhasil ditambahkan ke jadwal ujian ini.")
                            ->success()
                            ->send();
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make()->label("Keluarkan"),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make()->label('Keluarkan Terpilih'),
                ]),
            ]);
    }
}
