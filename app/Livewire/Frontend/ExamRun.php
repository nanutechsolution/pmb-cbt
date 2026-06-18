<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UjianSesi;
use App\Models\BankSoal;
use App\Models\JawabanPeserta;
use App\Models\PaketUjianSoal;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.exam')]
class ExamRun extends Component
{
    public $sesi_id;
    public $sesi;
    public $soal_ids = [];
    public $current_index = 0;
    
    // Array untuk menyimpan status jawaban dan ragu-ragu di memori komponen
    public $jawaban_tersimpan = [];
    public $ragu_ragu = [];

    public function mount($sesi_id)
    {
        $this->sesi_id = $sesi_id;
        
        // Pastikan hanya pemilik sesi yang bisa mengakses
        $this->sesi = UjianSesi::with('jadwalUjian.paketUjian')
            ->where('peserta_id', Auth::user()->peserta->id)
            ->findOrFail($sesi_id);

        if ($this->sesi->status === 'selesai') {
            return redirect()->route('dashboard.peserta')->withErrors('Ujian ini sudah Anda selesaikan.');
        }

        // Ambil daftar ID soal dari Paket Ujian yang diujikan
        $this->soal_ids = PaketUjianSoal::where('paket_ujian_id', $this->sesi->jadwalUjian->paket_ujian_id)
            ->pluck('bank_soal_id')
            ->toArray();

        // Tarik riwayat jawaban jika peserta sempat keluar/refresh halaman
        $riwayat_jawaban = JawabanPeserta::where('ujian_sesi_id', $this->sesi->id)->get();
        foreach ($riwayat_jawaban as $rj) {
            if ($rj->pilihan_jawaban_id) {
                $this->jawaban_tersimpan[$rj->bank_soal_id] = $rj->pilihan_jawaban_id;
            }
            $this->ragu_ragu[$rj->bank_soal_id] = $rj->ragu_ragu;
        }
    }

    public function setSoal($index)
    {
        if (isset($this->soal_ids[$index])) {
            $this->current_index = $index;
        }
    }

    public function nextSoal()
    {
        if ($this->current_index < count($this->soal_ids) - 1) {
            $this->current_index++;
        }
    }

    public function prevSoal()
    {
        if ($this->current_index > 0) {
            $this->current_index--;
        }
    }

    // Fungsi otomatis dipanggil saat peserta memilih opsi A/B/C/D
    public function simpanJawaban($soal_id, $pilihan_id)
    {
        JawabanPeserta::updateOrCreate(
            [
                'ujian_sesi_id' => $this->sesi->id,
                'bank_soal_id' => $soal_id,
            ],
            [
                'pilihan_jawaban_id' => $pilihan_id,
            ]
        );

        $this->jawaban_tersimpan[$soal_id] = $pilihan_id;
    }

    public function toggleRagu($soal_id)
    {
        $status_ragu = isset($this->ragu_ragu[$soal_id]) ? !$this->ragu_ragu[$soal_id] : true;

        JawabanPeserta::updateOrCreate(
            [
                'ujian_sesi_id' => $this->sesi->id,
                'bank_soal_id' => $soal_id,
            ],
            [
                'ragu_ragu' => $status_ragu,
            ]
        );

        $this->ragu_ragu[$soal_id] = $status_ragu;
    }

    public function selesaiUjian()
    {
        $this->sesi->update([
            'status' => 'selesai',
            'waktu_selesai' => now(), // Catat waktu asli selesai
        ]);

        // Auto-grading sederhana untuk soal Pilihan Ganda
        $total_nilai = 0;
        $jawabans = JawabanPeserta::with('pilihanJawaban')->where('ujian_sesi_id', $this->sesi->id)->get();
        foreach ($jawabans as $j) {
            if ($j->pilihanJawaban && $j->pilihanJawaban->is_benar) {
                $total_nilai += $j->pilihanJawaban->poin;
            }
        }

        // Simpan ke tabel Hasil Ujian
        $this->sesi->hasilUjian()->create([
            'total_nilai' => $total_nilai,
            // Anda bisa menambahkan logika kelulusan di sini jika ada passing grade
        ]);

        return redirect()->route('dashboard.peserta');
    }

    public function render()
    {
        $current_soal_id = $this->soal_ids[$this->current_index] ?? null;
        // Ambil data detail soal yang sedang aktif beserta pilihan jawabannya
        $soal_aktif = $current_soal_id ? BankSoal::with('pilihanJawabans')->find($current_soal_id) : null;

        return view('livewire.frontend.exam-run', [
            'soal_aktif' => $soal_aktif,
            'total_soal' => count($this->soal_ids)
        ]);
    }
}