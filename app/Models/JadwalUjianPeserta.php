<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JadwalUjianPeserta extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function jadwalUjian()
    {
        return $this->belongsTo(JadwalUjian::class);
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }
}