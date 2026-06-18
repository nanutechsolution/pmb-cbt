<div class="p-8 bg-gray-900 min-h-screen text-white" wire:poll.2s>
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 flex items-center gap-3">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
            LIVE MONITORING UJIAN
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Stat Card -->
            <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700">
                <p class="text-gray-400 text-sm">Peserta Aktif</p>
                <h2 class="text-4xl font-bold text-blue-400">
                    {{ \App\Models\UjianSesi::where('status', 'berjalan')->count() }}
                </h2>
            </div>
            <!-- Tambahkan stat lainnya sesuai kebutuhan -->
        </div>

        <div class="bg-gray-800 rounded-2xl overflow-hidden border border-gray-700">
            <table class="w-full text-left">
                <thead class="bg-gray-700 text-gray-300 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Jadwal</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($sesis as $sesi)
                    <tr class="hover:bg-gray-750 transition">
                        <td class="px-6 py-4">{{ $sesi->peserta->user->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $sesi->jadwalUjian->nama_jadwal ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded {{ $sesi->status == 'berjalan' ? 'bg-blue-500' : 'bg-green-500' }}">
                                {{ $sesi->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>