<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PaketUjian extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function paketUjianSoals()
    {
        return $this->hasMany(PaketUjianSoal::class);
    }

    public function jadwalUjians()
    {
        return $this->hasMany(JadwalUjian::class);
    }
}