<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JadwalUjian extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function paketUjian()
    {
        return $this->belongsTo(PaketUjian::class);
    }

    public function jadwalUjianPesertas()
    {
        return $this->hasMany(JadwalUjianPeserta::class);
    }

    public function ujianSesis()
    {
        return $this->hasMany(UjianSesi::class);
    }
}