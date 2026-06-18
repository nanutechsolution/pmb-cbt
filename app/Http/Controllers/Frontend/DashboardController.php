<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalUjian;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Pastikan hanya peserta yang bisa mengakses dashboard ini
        if (!$user->hasRole('peserta')) {
            return redirect('/admin');
        }

        $peserta = $user->peserta;

        if (!$peserta) {
            abort(403, 'Data profil peserta tidak ditemukan.');
        }

        // Ambil jadwal ujian yang di-assign ke peserta ini
        $jadwals = JadwalUjian::whereHas('jadwalUjianPesertas', function($query) use ($peserta) {
            $query->where('peserta_id', $peserta->id);
        })->with('paketUjian')->get();

        return view('frontend.dashboard', compact('jadwals', 'peserta'));
    }
}