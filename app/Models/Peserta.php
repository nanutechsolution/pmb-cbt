<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Peserta extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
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