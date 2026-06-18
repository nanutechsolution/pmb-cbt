<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PesertaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create()->assignRole('peserta')->id,
            'no_peserta' => 'PMB' . date('Y') . $this->faker->unique()->numerify('#####'),
            'no_hp' => $this->faker->phoneNumber(),
            'prodi_1' => $this->faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Manajemen', 'Akuntansi']),
            'prodi_2' => $this->faker->randomElement(['Ilmu Komunikasi', 'Hukum', 'Teknik Sipil', 'Teknik Industri']),
            'is_active' => true,
        ];
    }
}