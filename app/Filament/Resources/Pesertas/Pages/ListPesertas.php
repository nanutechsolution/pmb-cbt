<?php

namespace App\Filament\Resources\Pesertas\Pages;

use App\Filament\Resources\Pesertas\PesertaResource;
use App\Imports\PesertaImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListPesertas extends ListRecords
{
    protected static string $resource = PesertaResource::class;


    // public function getHeader(): ?View
    // {
    //     return view('filament.resources.pesertas.pages.list-pesertas-header');
    // }
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function () {
                    // Header kolom yang dibutuhkan untuk Peserta
                    $headers = [
                        'nama',
                        'email',
                        'password',
                        'no_peserta',
                        'no_hp',
                        'prodi_1',
                        'prodi_2'
                    ];

                    $callback = function () use ($headers) {
                        $file = fopen('php://output', 'w');
                        // Tulis header
                        fputcsv($file, $headers);

                        // Contoh baris 1: Data lengkap
                        fputcsv($file, ['Budi Santoso', 'budi@gmail.com', 'budi123', 'PMB2026001', '081234567890', 'Teknik Informatika', 'Sistem Informasi']);
                        // Contoh baris 2: Data dengan password kosong (akan menggunakan default 'password123' di proses import)
                        fputcsv($file, ['Siti Aminah', 'siti@gmail.com', '', 'PMB2026002', '089876543210', 'Manajemen', 'Akuntansi']);

                        fclose($file);
                    };

                    return response()->stream($callback, 200, [
                        'Content-Type' => 'text/csv',
                        'Content-Disposition' => 'attachment; filename="Template_Data_Peserta.csv"',
                    ]);
                }),
            Action::make('importExcel')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->schema([
                    FileUpload::make('file')
                        ->label('Pilih File Excel (.xlsx / .csv)')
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
                    // Ambil path file yang diupload
                    $filePath = storage_path('app/private/' . $data['file']);

                    // Periksa fallback untuk kompatibilitas versi Laravel
                    if (!file_exists($filePath)) {
                        $filePath = storage_path('app/' . $data['file']);
                    }

                    try {
                        \Maatwebsite\Excel\Facades\Excel::import(new PesertaImport, $filePath);

                        Notification::make()
                            ->title('Import Berhasil')
                            ->body('Data peserta berhasil dimasukkan ke sistem.')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import Gagal')
                            ->body('Terjadi kesalahan format data: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
        ];
    }
}
