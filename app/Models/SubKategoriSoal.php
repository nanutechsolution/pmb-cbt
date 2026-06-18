<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SubKategoriSoal extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function kategoriSoal()
    {
        return $this->belongsTo(KategoriSoal::class);
    }

    public function bankSoals()
    {
        return $this->hasMany(BankSoal::class);
    }
}