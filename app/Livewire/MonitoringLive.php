<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UjianSesi;

#[Layout('layouts.exam')] // Pastikan menggunakan layout yang tersedia
class MonitoringLive extends Component
{
    public function render()
    {
        // Menggunakan path yang eksplisit sesuai folder resources/views/livewire/
        return view('livewire.monitoring-live', [
            'sesis' => UjianSesi::with('peserta.user', 'jadwalUjian')
                        ->latest()
                        ->get()
        ]);
    }
}