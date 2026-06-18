<?php

namespace App\Filament\Resources\Pesertas\Pages;

use App\Filament\Resources\Pesertas\PesertaResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreatePeserta extends CreateRecord
{
    protected static string $resource = PesertaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // 1. Buat User baru
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Berikan Role
        $user->assignRole('peserta');

        // 2. Simpan user_id ke dalam $data agar masuk ke tabel Peserta
        $data['user_id'] = $user->id;

        // 3. Hapus field yang bukan milik tabel Peserta
        unset($data['name']);
        unset($data['email']);
        unset($data['password']);

        return $data; // Data akan diproses oleh Filament secara otomatis (getModel()::create($data))
    }
}
