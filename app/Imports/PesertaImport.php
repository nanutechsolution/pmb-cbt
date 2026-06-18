<?php

namespace App\Imports;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PesertaImport implements ToCollection, WithHeadingRow
{
    // Fungsi untuk memperbaiki typo nama prodi secara otomatis
    private function standarisasiProdi($namaProdi)
    {
        if (empty($namaProdi)) return null;

        // Ubah menjadi huruf kecil semua dan hapus spasi ekstra di awal/akhir
        $prodi = trim(strtolower($namaProdi));

        // Kamus Mapping (Daftar Typo yang sering terjadi -> Nama Baku)
        $mapping = [
            // D3 Manajemen Informatika
            'mi' => 'D3 Manajemen Informatika',
            'manajemen informatika' => 'D3 Manajemen Informatika',
            'managemen informatika' => 'D3 Manajemen Informatika',
            'manajemen informatik' => 'D3 Manajemen Informatika',
            'd3 manajemen informatika' => 'D3 Manajemen Informatika',
            'd3 mi' => 'D3 Manajemen Informatika',

            // S1 Teknik Informatika
            'ti' => 'S1 Teknik Informatika',
            'tehnik informatika' => 'S1 Teknik Informatika',
            'teknik informatik' => 'S1 Teknik Informatika',
            'informatika' => 'S1 Teknik Informatika',
            's1 teknik informatika' => 'S1 Teknik Informatika',
            's1 ti' => 'S1 Teknik Informatika',
            
            // S1 Teknik Lingkungan
            'tl' => 'S1 Teknik Lingkungan',
            'tehnik lingkungan' => 'S1 Teknik Lingkungan',
            'teknik lingkungan' => 'S1 Teknik Lingkungan',
            'lingkungan' => 'S1 Teknik Lingkungan',
            's1 teknik lingkungan' => 'S1 Teknik Lingkungan',
            's1 tl' => 'S1 Teknik Lingkungan',

            // S1 Keselamatan dan Kesehatan Kerja (K3)
            'k3' => 'S1 Keselamatan dan Kesehatan Kerja (K3)',
            'keselamatan dan kesehatan kerja' => 'S1 Keselamatan dan Kesehatan Kerja (K3)',
            'keselamatan dan kesehatan kerja (k3)' => 'S1 Keselamatan dan Kesehatan Kerja (K3)',
            's1 keselamatan dan kesehatan kerja' => 'S1 Keselamatan dan Kesehatan Kerja (K3)',
            's1 k3' => 'S1 Keselamatan dan Kesehatan Kerja (K3)',

            // S1 Administrasi Rumah Sakit
            'ars' => 'S1 Administrasi Rumah Sakit',
            'administrasi rumah sakit' => 'S1 Administrasi Rumah Sakit',
            'admin rumah sakit' => 'S1 Administrasi Rumah Sakit',
            's1 administrasi rumah sakit' => 'S1 Administrasi Rumah Sakit',
            's1 ars' => 'S1 Administrasi Rumah Sakit',

            // S1 Pendidikan Teknologi Informasi
            'pti' => 'S1 Pendidikan Teknologi Informasi',
            'pendidikan teknologi informasi' => 'S1 Pendidikan Teknologi Informasi',
            'pendidikan ti' => 'S1 Pendidikan Teknologi Informasi',
            's1 pendidikan teknologi informasi' => 'S1 Pendidikan Teknologi Informasi',
            's1 pti' => 'S1 Pendidikan Teknologi Informasi',
            
            // S1 Bisnis Digital
            'bd' => 'S1 Bisnis Digital',
            'bisnis digital' => 'S1 Bisnis Digital',
            's1 bisnis digital' => 'S1 Bisnis Digital',
            'digital bisnis' => 'S1 Bisnis Digital',
            's1 bd' => 'S1 Bisnis Digital',
        ];

        // Jika prodi yang diketik (dalam huruf kecil) ada di kamus mapping,
        // kembalikan nama bakunya.
        // Jika tidak ada di kamus, kembalikan nama aslinya (dengan Huruf Kapital Di Awal Kata).
        return isset($mapping[$prodi]) ? $mapping[$prodi] : ucwords($prodi);
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Lewati baris jika email atau no_peserta kosong
            if (empty($row['email']) || empty($row['no_peserta'])) {
                continue;
            }

            // 1. Buat atau cari User berdasarkan email
            $user = User::firstOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['nama'],
                    // Jika password di excel kosong, gunakan default 'password123'
                    'password' => Hash::make($row['password'] ?? 'password123'), 
                ]
            );

            // Pastikan user memiliki role peserta
            if (!$user->hasRole('peserta')) {
                $user->assignRole('peserta');
            }

            // 2. Buat atau update data Peserta berdasarkan no_peserta
            Peserta::updateOrCreate(
                ['no_peserta' => $row['no_peserta']],
                [
                    'user_id' => $user->id,
                    'no_hp' => $row['no_hp'] ?? null,
                    // Panggil fungsi standarisasi sebelum menyimpan ke database
                    'prodi_1' => $this->standarisasiProdi($row['prodi_1'] ?? null),
                    'prodi_2' => $this->standarisasiProdi($row['prodi_2'] ?? null),
                    'is_active' => true,
                ]
            );
        }
    }
}