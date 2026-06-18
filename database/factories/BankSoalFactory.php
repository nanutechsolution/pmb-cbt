<?php

namespace Database\Factories;

use App\Models\SubKategoriSoal;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankSoalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sub_kategori_soal_id' => SubKategoriSoal::factory(),
            'pertanyaan' => '<p>' . $this->faker->paragraph() . '</p>',
            'tipe_soal' => 'pg',
            'tingkat_kesulitan' => $this->faker->numberBetween(1, 3),
        ];
    }
}