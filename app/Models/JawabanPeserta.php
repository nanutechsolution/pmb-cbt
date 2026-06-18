<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JawabanPeserta extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'ragu_ragu' => 'boolean',
    ];

    public function ujianSesi()
    {
        return $this->belongsTo(UjianSesi::class);
    }

    public function bankSoal()
    {
        return $this->belongsTo(BankSoal::class);
    }

    public function pilihanJawaban()
    {
        return $this->belongsTo(PilihanJawaban::class);
    }
}