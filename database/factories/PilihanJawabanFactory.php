<?php

namespace Database\Factories;

use App\Models\BankSoal;
use Illuminate\Database\Eloquent\Factories\Factory;

class PilihanJawabanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'bank_soal_id' => BankSoal::factory(),
            'teks_pilihan' => '<p>' . $this->faker->sentence() . '</p>',
            'is_benar' => false,
            'poin' => 0,
        ];
    }
}