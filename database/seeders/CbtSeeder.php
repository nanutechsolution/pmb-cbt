<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peserta;
use App\Models\KategoriSoal;
use App\Models\SubKategoriSoal;
use App\Models\BankSoal;
use App\Models\PilihanJawaban;
use App\Models\PaketUjian;
use App\Models\PaketUjianSoal;
use App\Models\JadwalUjian;

class CbtSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 10 Peserta Dummy
        Peserta::factory(10)->create();

        // 2. Buat Kategori: Tes Potensi Akademik (TPA) & Tes Bahasa Inggris (TBI)
        $tpa = KategoriSoal::create(['nama' => 'Tes Potensi Akademik', 'deskripsi' => 'Ujian TPA PMB']);
        $tbi = KategoriSoal::create(['nama' => 'Tes Bahasa Inggris', 'deskripsi' => 'Ujian TBI PMB']);

        // 3. Buat Sub Kategori
        $subLogika = SubKategoriSoal::create(['kategori_soal_id' => $tpa->id, 'nama' => 'Logika Formal']);
        $subMatematika = SubKategoriSoal::create(['kategori_soal_id' => $tpa->id, 'nama' => 'Matematika Dasar']);
        $subReading = SubKategoriSoal::create(['kategori_soal_id' => $tbi->id, 'nama' => 'Reading Comprehension']);

        // 4. Buat 10 Soal PG untuk Sub Kategori Logika beserta 4 Pilihan Jawaban
        for ($i = 0; $i < 10; $i++) {
            $soal = BankSoal::factory()->create([
                'sub_kategori_soal_id' => $subLogika->id,
            ]);

            // Buat 4 pilihan jawaban
            $pilihan = [];
            for ($j = 0; $j < 4; $j++) {
                $pilihan[] = PilihanJawaban::factory()->create([
                    'bank_soal_id' => $soal->id,
                    'is_benar' => false,
                    'poin' => 0
                ]);
            }

            // Set salah satu pilihan menjadi benar (random)
            $jawabanBenar = $pilihan[array_rand($pilihan)];
            $jawabanBenar->update([
                'is_benar' => true,
                'poin' => 10 // misal poin per soal 10
            ]);
        }

        // 5. Buat Paket Ujian
        $paket1 = PaketUjian::create([
            'nama_paket' => 'Paket Utama Gelombang 1',
            'deskripsi' => 'Soal TPA dan TBI untuk PMB Gelombang 1',
        ]);

        // Masukkan semua soal yang ada di bank soal ke dalam paket ini
        $allSoal = BankSoal::all();
        foreach ($allSoal as $soal) {
            PaketUjianSoal::create([
                'paket_ujian_id' => $paket1->id,
                'bank_soal_id' => $soal->id,
            ]);
        }

        // 6. Buat Jadwal Ujian
        JadwalUjian::create([
            'paket_ujian_id' => $paket1->id,
            'nama_jadwal' => 'Simulasi Ujian PMB 2026',
            'waktu_mulai' => now()->subMinutes(10), // Bisa langsung dikerjakan
            'waktu_selesai' => now()->addDays(2),
            'durasi' => 90, // 90 menit
            'pin' => '123456',
        ]);
    }
}