<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PaketUjianSoal extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function paketUjian()
    {
        return $this->belongsTo(PaketUjian::class);
    }

    public function bankSoal()
    {
        return $this->belongsTo(BankSoal::class);
    }
}