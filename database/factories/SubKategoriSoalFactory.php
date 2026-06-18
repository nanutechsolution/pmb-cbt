<?php

namespace Database\Factories;

use App\Models\KategoriSoal;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubKategoriSoalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_soal_id' => KategoriSoal::factory(),
            'nama' => $this->faker->words(3, true),
        ];
    }
}