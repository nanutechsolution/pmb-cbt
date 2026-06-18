<div wire:poll.5s class="p-6">

    <h2 class="text-xl font-bold mb-4">Monitoring Ujian Real-Time</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Peserta Baru Selesai -->
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-bold text-green-600 mb-3">Baru Saja Submit (10 Terakhir)</h3>
            <ul class="divide-y">
                @foreach($baruSelesai as $sesi)
                <li class="py-2">
                    <span class="font-semibold">{{ $sesi->peserta->user->name }}</span>
                    <span class="text-sm text-gray-500">({{ $sesi->peserta->no_peserta }})</span>
                    <p class="text-xs text-blue-500">{{ $sesi->jadwalUjian->nama_jadwal }}</p>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Peserta Sedang Ujian -->
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-bold text-blue-600 mb-3">Sedang Berlangsung</h3>
            <ul class="divide-y">
                @foreach($sesiBerjalan as $sesi)
                <li class="py-2 flex justify-between">
                    <span>{{ $sesi->peserta->user->name }}</span>
                    <span class="text-xs bg-yellow-100 px-2 py-1 rounded">Aktif</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>