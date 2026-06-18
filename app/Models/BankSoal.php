<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class BankSoal extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function subKategoriSoal()
    {
        return $this->belongsTo(SubKategoriSoal::class);
    }

    public function pilihanJawabans()
    {
        return $this->hasMany(PilihanJawaban::class);
    }

    public function paketUjianSoals()
    {
        return $this->hasMany(PaketUjianSoal::class);
    }
}