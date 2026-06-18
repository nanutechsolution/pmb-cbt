<div class="p-6 bg-slate-950 min-h-screen text-slate-100" wire:poll.10s>
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-black tracking-tight text-white uppercase">Monitoring Ujian Susulan</h1>
            <p class="text-slate-400">Data terupdate setiap 10 detik</p>
        </div>
        
        <!-- Search Input -->
        <div class="relative">
            <input 
                wire:model.live.debounce.300ms="search" 
                type="text" 
                placeholder="Cari nama peserta..."
                class="bg-slate-900 border-2 border-slate-700 text-white rounded-lg px-6 py-3 w-80 focus:border-blue-500 focus:outline-none text-lg"
            >
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-slate-900 rounded-xl overflow-hidden border border-slate-800 shadow-2xl">
        <table class="w-full text-left">
            <thead class="bg-blue-900/30 border-b border-blue-900/50">
                <tr>
                    <th class="p-5 text-lg font-bold">Nama Peserta</th>
                    <th class="p-5 text-lg font-bold">Status</th>
                    <th class="p-5 text-lg font-bold">Waktu Mulai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($sesis as $sesi)
                <tr class="hover:bg-slate-800 transition">
                    <td class="p-5 text-2xl font-semibold">{{ $sesi->peserta->user->name ?? 'N/A' }}</td>
                    <td class="p-5">
                        <span class="px-4 py-1 rounded-full text-sm font-bold {{ $sesi->status == 'selesai' ? 'bg-green-900 text-green-300' : 'bg-amber-900 text-amber-300' }}">
                            {{ strtoupper($sesi->status) }}
                        </span>
                    </td>
                    <td class="p-5 text-lg font-mono text-slate-400">{{ $sesi->created_at->format('H:i:s') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-10 text-center text-slate-500 text-2xl">Data tidak ditemukan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>