<?php

namespace App\Filament\Resources\PaketUjians\RelationManagers;

use App\Models\BankSoal;
use App\Models\PaketUjianSoal;
use App\Models\SubKategoriSoal;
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

class PaketUjianSoalsRelationManager extends RelationManager
{
    protected static string $relationship = 'paketUjianSoals';
    protected static ?string $title = 'Daftar Soal di Paket Ini';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextColumn::make('bankSoal.subKategoriSoal.nama')
                    ->label('Sub Kategori')
                    ->sortable(),
                TextColumn::make('bankSoal.pertanyaan')
                    ->label('Pertanyaan')
                    ->html()
                    ->limit(50),
                TextColumn::make('bankSoal.tipe_soal')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => strtoupper($state)),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('bankSoal.pertanyaan')
            ->columns([
                TextColumn::make('bankSoal.subKategoriSoal.nama')
                    ->label('Sub Kategori')
                    ->sortable(),
                TextColumn::make('bankSoal.pertanyaan')
                    ->label('Pertanyaan')
                    ->html()
                    ->limit(50),
                TextColumn::make('bankSoal.tipe_soal')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => strtoupper($state)),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Pilih Manual'),

                Action::make('tarikSoalMassal')
                    ->label('Tarik Soal Otomatis')
                    ->icon('heroicon-o-bolt') // Icon petir agar terlihat canggih
                    ->color('warning')
                    ->schema([
                        Select::make('sub_kategori_soal_id')
                            ->label('Sumber Sub Kategori Soal')
                            ->options(SubKategoriSoal::pluck('nama', 'id'))
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('jumlah_soal')
                            ->label('Jumlah Soal yang Ditarik')
                            ->numeric()
                            ->helperText('Isi angka (misal: 20) untuk menarik soal secara ACAK/RANDOM. Kosongkan jika ingin menarik SEMUA soal di Sub Kategori tersebut.'),
                    ])
                    ->action(function (array $data, $livewire): void {
                        // Ambil ID Paket Ujian yang sedang dibuka
                        $paketUjianId = $livewire->ownerRecord->id;

                        // Query Bank Soal berdasarkan sub kategori yang dipilih
                        $query = BankSoal::where('sub_kategori_soal_id', $data['sub_kategori_soal_id']);

                        // Jika panitia mengisi jumlah, ambil secara acak (Random)
                        if (!empty($data['jumlah_soal'])) {
                            $query->inRandomOrder()->limit($data['jumlah_soal']);
                        }

                        $soals = $query->get();
                        $count = 0;

                        foreach ($soals as $soal) {
                            // Cek agar tidak ada soal ganda (duplicate) di paket yang sama
                            $exists = PaketUjianSoal::where('paket_ujian_id', $paketUjianId)
                                ->where('bank_soal_id', $soal->id)
                                ->exists();

                            if (!$exists) {
                                PaketUjianSoal::create([
                                    'paket_ujian_id' => $paketUjianId,
                                    'bank_soal_id' => $soal->id,
                                ]);
                                $count++;
                            }
                        }

                        // Tampilkan notifikasi hasil
                        Notification::make()
                            ->title('Berhasil Menarik Soal')
                            ->body("Sebanyak {$count} soal baru berhasil dimasukkan ke Paket Ujian ini.")
                            ->success()
                            ->send();
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
