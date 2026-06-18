<?php

namespace App\Filament\Resources\BankSoals\Pages;

use App\Filament\Resources\BankSoals\BankSoalResource;
use App\Imports\BankSoalImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Excel;

class ListBankSoals extends ListRecords
{
    protected static string $resource = BankSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function () {
                    $headers = [
                        'pertanyaan',
                        'tipe_soal',
                        'tingkat_kesulitan',
                        'pilihan_a',
                        'pilihan_b',
                        'pilihan_c',
                        'pilihan_d',
                        'pilihan_e',
                        'kunci_jawaban',
                        'poin'
                    ];

                    $callback = function () use ($headers) {
                        $file = fopen('php://output', 'w');
                        fputcsv($file, $headers);

                        // Contoh format data yang benar untuk PG
                        fputcsv($file, ['Siapa penemu bola lampu pijar?', 'pg', 1, 'Thomas Edison', 'Albert Einstein', 'Isaac Newton', 'Nikola Tesla', '', 'a', 10]);
                        // Contoh format data yang benar untuk Essay
                        fputcsv($file, ['Jelaskan teori relativitas secara singkat!', 'essay', 3, '', '', '', '', '', '', 0]);

                        fclose($file);
                    };

                    return response()->stream($callback, 200, [
                        'Content-Type' => 'text/csv',
                        'Content-Disposition' => 'attachment; filename="Template_Soal_CBT.csv"',
                    ]);
                }),

            Action::make('importExcel')
                ->label('Import Soal (Excel)')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->schema([
                    Select::make('sub_kategori_soal_id')
                        ->label('Tujuan Sub Kategori')
                        ->relationship('subKategoriSoal', 'nama')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->helperText('Semua soal dari Excel akan dimasukkan ke Sub Kategori ini.'),
                    FileUpload::make('file')
                        ->label('File Template Soal (.xlsx / .csv)')
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv'
                        ])
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $filePath = storage_path('app/private/' . $data['file']);
                    if (!file_exists($filePath)) {
                        $filePath = storage_path('app/' . $data['file']);
                    }

                    try {
                        // GANTI BARIS INI: Tambahkan \Maatwebsite\Excel\Facades\ di depannya
                        \Maatwebsite\Excel\Facades\Excel::import(new BankSoalImport($data['sub_kategori_soal_id']), $filePath);

                        Notification::make()
                            ->title('Import Soal Berhasil')
                            ->body('Pertanyaan dan Pilihan Jawaban telah ditambahkan ke Bank Soal.')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import Gagal')
                            ->body('Format Excel tidak sesuai: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
        ];
    }
}
