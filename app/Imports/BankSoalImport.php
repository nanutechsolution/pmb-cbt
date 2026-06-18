<?php

namespace App\Imports;

use App\Models\BankSoal;
use App\Models\PilihanJawaban;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BankSoalImport implements ToCollection, WithHeadingRow
{
    private $subKategoriId;

    // Menangkap ID Sub Kategori dari form Filament
    public function __construct($subKategoriId)
    {
        $this->subKategoriId = $subKategoriId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Lewati baris kosong
            if (empty($row['pertanyaan'])) {
                continue;
            }

            // 1. Simpan Pertanyaan ke Bank Soal
            $soal = BankSoal::create([
                'sub_kategori_soal_id' => $this->subKategoriId,
                'pertanyaan' => '<p>' . $row['pertanyaan'] . '</p>', // Bungkus tag p agar kompatibel dengan Rich Editor
                'tipe_soal' => strtolower($row['tipe_soal'] ?? 'pg'),
                'tingkat_kesulitan' => $row['tingkat_kesulitan'] ?? 1,
            ]);

            // 2. Simpan Pilihan Jawaban jika tipe soal adalah Pilihan Ganda (PG)
            if ($soal->tipe_soal === 'pg') {
                $opsi = ['a', 'b', 'c', 'd', 'e']; // Mendukung hingga opsi E
                $kunci = strtolower($row['kunci_jawaban'] ?? 'a');

                foreach ($opsi as $huruf) {
                    // Cek apakah di excel ada kolom pilihan_a, pilihan_b, dst dan tidak kosong
                    if (!empty($row["pilihan_{$huruf}"])) {
                        PilihanJawaban::create([
                            'bank_soal_id' => $soal->id,
                            'teks_pilihan' => '<p>' . $row["pilihan_{$huruf}"] . '</p>',
                            'is_benar' => ($kunci === $huruf),
                            'poin' => ($kunci === $huruf) ? ($row['poin'] ?? 10) : 0,
                        ]);
                    }
                }
            }
        }
    }
}