<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalUjian;
use App\Models\UjianSesi;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function confirm($jadwal_id)
    {
        $user = Auth::user();
        $peserta = $user->peserta;

        $jadwal = JadwalUjian::whereHas('jadwalUjianPesertas', function($q) use ($peserta) {
            $q->where('peserta_id', $peserta->id);
        })->findOrFail($jadwal_id);

        // Cek apakah jadwal sedang berlangsung
        $now = now();
        if (!$now->between($jadwal->waktu_mulai, $jadwal->waktu_selesai)) {
            return redirect()->route('dashboard.peserta')->withErrors('Ujian ini sedang tidak aktif.');
        }

        // Cek apakah peserta sudah pernah memulai ujian ini
        $sesi = UjianSesi::where('jadwal_ujian_id', $jadwal->id)
            ->where('peserta_id', $peserta->id)
            ->first();

        if ($sesi) {
            if ($sesi->status === 'selesai') {
                return redirect()->route('dashboard.peserta')->withErrors('Anda sudah menyelesaikan ujian ini.');
            }
            // Jika status masih berjalan, arahkan langsung ke halaman lembar soal (Livewire nanti)
            return redirect()->route('exam.run', $sesi->id);
        }

        return view('frontend.exam-confirmation', compact('jadwal'));
    }

    public function start(Request $request, $jadwal_id)
    {
        $user = Auth::user();
        $peserta = $user->peserta;

        $jadwal = JadwalUjian::findOrFail($jadwal_id);

        // Validasi PIN jika jadwal memiliki PIN
        if (!empty($jadwal->pin)) {
            $request->validate([
                'pin' => 'required|string',
            ]);

            if ($request->pin !== $jadwal->pin) {
                return back()->withErrors(['pin' => 'PIN ujian yang Anda masukkan salah.']);
            }
        }

        // Buat Sesi Ujian Baru
        $sesi = UjianSesi::create([
            'jadwal_ujian_id' => $jadwal->id,
            'peserta_id' => $peserta->id,
            'waktu_mulai' => now(),
            'waktu_selesai' => now()->addMinutes($jadwal->durasi),
            'sisa_waktu' => $jadwal->durasi * 60, // konversi ke detik
            'status' => 'berjalan',
        ]);

        // Arahkan ke rute lembar soal ujian (akan kita buat di tahap selanjutnya)
        return redirect()->route('exam.run', $sesi->id);
    }
}