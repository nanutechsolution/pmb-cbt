<?php

namespace App\Livewire\Admin;

use App\Models\UjianSesi;
use Livewire\Component;

class LiveMonitoring extends Component
{
    public function render()
    {
        return view('livewire.admin.live-monitoring', [
            'sesiBerjalan' => UjianSesi::where('status', 'berjalan')
                ->with(['peserta.user', 'jadwalUjian'])
                ->latest()
                ->get(),
            'baruSelesai' => UjianSesi::where('status', 'selesai')
                ->with(['peserta.user', 'jadwalUjian'])
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }
}
