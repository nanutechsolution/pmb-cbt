<div class="min-h-screen bg-gray-50 flex flex-col font-sans pb-20 lg:pb-0">
    <!-- Header Top Bar -->
    <header class="bg-gradient-to-r from-blue-700 to-blue-800 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 lg:py-4 flex justify-between items-center">
            <div class="flex-1 min-w-0 pr-4">
                <h1 class="text-base md:text-xl font-bold truncate tracking-wide">{{ $sesi->jadwalUjian->nama_jadwal }}</h1>
                <p class="text-xs md:text-sm text-blue-200 truncate mt-0.5">
                    {{ Auth::user()->name }} <span class="hidden sm:inline">({{ Auth::user()->peserta->no_peserta }})</span>
                </p>
            </div>
            <div class="flex-shrink-0 text-center">
                <p class="text-[10px] md:text-xs text-blue-200 mb-1 uppercase tracking-wider font-semibold">Sisa Waktu</p>
                <div id="countdown-timer" class="text-lg md:text-2xl font-mono font-bold bg-white text-blue-800 px-3 md:px-4 py-1 rounded-lg shadow-inner">
                    --:--:--
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Grid -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col lg:flex-row gap-6">
        
        <!-- Area Kiri: Lembar Soal -->
        <div class="lg:w-3/4 flex flex-col gap-6">
            @if($soal_aktif)
                <!-- Card Soal -->
                <div wire:key="soal-{{ $soal_aktif->id }}" class="bg-white shadow-sm rounded-2xl p-5 md:p-8 border border-gray-100 relative">
                    <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-5">
                        <h2 class="text-lg md:text-xl font-extrabold text-gray-800">Soal No. {{ $current_index + 1 }}</h2>
                        <span class="text-xs font-semibold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full uppercase tracking-wider">
                            Tipe: {{ strtoupper($soal_aktif->tipe_soal) }}
                        </span>
                    </div>
                    
                    <!-- Pertanyaan -->
                    <div class="prose max-w-none text-gray-800 text-base md:text-lg mb-8 leading-relaxed">
                        {!! $soal_aktif->pertanyaan !!}
                    </div>

                    <!-- Pilihan Jawaban -->
                    @if($soal_aktif->tipe_soal === 'pg')
                        <div class="space-y-4">
                            @foreach($soal_aktif->pilihanJawabans as $index => $pilihan)
                                @php
                                    $huruf = range('A', 'Z')[$index];
                                    $is_selected = (isset($jawaban_tersimpan[$soal_aktif->id]) && $jawaban_tersimpan[$soal_aktif->id] == $pilihan->id);
                                @endphp
                                
                                <label wire:key="pilihan-{{ $pilihan->id }}" class="flex items-start p-4 md:p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 {{ $is_selected ? 'bg-blue-50 border-blue-500 shadow-sm' : 'bg-white hover:bg-gray-50 border-gray-200 hover:border-blue-200' }}">
                                    <div class="flex items-center h-6 mt-0.5">
                                        <input type="radio" 
                                            name="jawaban_{{ $soal_aktif->id }}" 
                                            value="{{ $pilihan->id }}"
                                            wire:click="simpanJawaban('{{ $soal_aktif->id }}', '{{ $pilihan->id }}')"
                                            class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500"
                                            {{ $is_selected ? 'checked' : '' }}
                                        >
                                    </div>
                                    <div class="ml-4 text-sm md:text-base text-gray-700 flex-grow prose max-w-none">
                                        <span class="font-bold mr-2 text-gray-900">{{ $huruf }}.</span> {!! $pilihan->teks_pilihan !!}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Navigasi Bawah -->
                <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-3 pb-safe flex justify-between items-center z-40 shadow-[0_-4px_10px_-1px_rgba(0,0,0,0.05)] lg:static lg:bg-transparent lg:border-none lg:shadow-none lg:p-0">
                    <button wire:click="prevSoal" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="flex flex-col lg:flex-row items-center gap-1 lg:gap-2 px-3 lg:px-6 py-2 lg:bg-white lg:shadow-sm lg:border lg:border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold rounded-xl text-sm transition-colors {{ $current_index == 0 ? 'opacity-40 cursor-not-allowed' : '' }}" {{ $current_index == 0 ? 'disabled' : '' }}>
                        <svg class="w-6 h-6 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        <span class="text-[10px] lg:text-sm">Kembali</span>
                    </button>

                    <button wire:key="ragu-{{ $soal_aktif->id }}" wire:click="toggleRagu('{{ $soal_aktif->id }}')" class="flex flex-col lg:flex-row items-center gap-1 lg:gap-2 px-4 lg:px-6 py-2 rounded-xl font-semibold text-sm transition-all {{ isset($ragu_ragu[$soal_aktif->id]) && $ragu_ragu[$soal_aktif->id] ? 'bg-yellow-100 text-yellow-700 ring-2 ring-yellow-400' : 'bg-gray-100 text-gray-500 hover:bg-gray-200 lg:bg-white lg:shadow-sm lg:border lg:border-gray-200' }}">
                        <svg class="w-6 h-6 lg:w-5 lg:h-5 {{ isset($ragu_ragu[$soal_aktif->id]) && $ragu_ragu[$soal_aktif->id] ? 'fill-current' : 'fill-none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span class="text-[10px] lg:text-sm">Ragu-ragu</span>
                    </button>

                    <button wire:click="nextSoal" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="flex flex-col lg:flex-row items-center gap-1 lg:gap-2 px-3 lg:px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm transition-colors shadow-sm {{ $current_index == ($total_soal - 1) ? 'opacity-40 cursor-not-allowed' : '' }}" {{ $current_index == ($total_soal - 1) ? 'disabled' : '' }}>
                        <svg class="w-6 h-6 lg:w-5 lg:h-5 lg:order-last" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-[10px] lg:text-sm">Berikutnya</span>
                    </button>
                </div>
            @endif
        </div>

        <!-- Area Kanan: Navigasi Nomor Soal -->
        <div class="lg:w-1/4">
            <div class="bg-white shadow-sm rounded-2xl p-5 border border-gray-100 lg:sticky lg:top-24">
                <h3 class="text-sm font-extrabold text-gray-800 mb-4 text-center border-b border-gray-100 pb-3 uppercase tracking-wider">Navigasi Soal</h3>
                
                <div class="grid grid-cols-5 sm:grid-cols-8 lg:grid-cols-5 gap-2 mb-6 max-h-[40vh] lg:max-h-none overflow-y-auto p-1">
                    @foreach($soal_ids as $index => $id)
                        @php
                            $is_current = ($current_index == $index);
                            $is_answered = isset($jawaban_tersimpan[$id]);
                            $is_ragu = isset($ragu_ragu[$id]) && $ragu_ragu[$id];

                            $btn_class = 'bg-white border-gray-200 text-gray-700 hover:bg-gray-100'; 
                            if ($is_ragu) { $btn_class = 'bg-yellow-400 border-yellow-500 text-white shadow-sm'; } 
                            elseif ($is_answered) { $btn_class = 'bg-green-500 border-green-600 text-white shadow-sm'; }
                            if ($is_current) { $btn_class .= ' ring-4 ring-blue-200 ring-offset-1 border-blue-500 z-10 scale-110'; }
                        @endphp
                        <button wire:click="setSoal({{ $index }})" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="w-full aspect-square flex items-center justify-center text-xs md:text-sm font-bold border rounded-lg transition-all {{ $btn_class }}">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 pt-5 mt-2">
                    <button onclick="confirmFinish({{ count($soal_ids) - count($jawaban_tersimpan) }})" class="w-full bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 font-bold py-3 md:py-4 rounded-xl text-sm transition-all flex items-center justify-center gap-2 group">
                        <svg class="w-5 h-5 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Selesaikan Ujian
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL PERINGATAN KECURANGAN (FULL SCREEN) -->
    <div id="cheat-modal" class="fixed inset-0 z-[9999] bg-red-900 bg-opacity-95 hidden flex-col items-center justify-center text-white px-6">
        <svg class="w-24 h-24 text-red-500 mb-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <h2 class="text-3xl md:text-5xl font-black mb-4 text-center uppercase tracking-wider">Peringatan Kecurangan!</h2>
        <p class="text-lg md:text-2xl text-center mb-2 font-medium">Anda terdeteksi meninggalkan halaman ujian atau membuka aplikasi lain.</p>
        <p class="text-md md:text-xl text-red-300 font-bold mb-10 text-center bg-red-950 px-6 py-2 rounded-full border border-red-800" id="violation-text">Pelanggaran: 1 / 3</p>
        
        <button onclick="dismissCheatWarning()" id="btn-mengerti" class="bg-white text-red-900 font-bold py-4 px-10 rounded-full text-lg hover:bg-gray-200 transition shadow-[0_0_30px_rgba(255,255,255,0.3)] transform hover:scale-105">
            SAYA MENGERTI & TIDAK AKAN MENGULANGI
        </button>
    </div>

    <!-- Script Timer & Anti-Cheat -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            // --- LOGIKA TIMER ---
            const endTime = new Date("{{ $sesi->waktu_selesai->toIso8601String() }}").getTime();
            const timerElement = document.getElementById('countdown-timer');

            const timerInterval = setInterval(function() {
                const now = new Date().getTime();
                const distance = endTime - now;

                if (distance < 0) {
                    clearInterval(timerInterval);
                    timerElement.innerHTML = "WAKTU HABIS";
                    timerElement.classList.replace('bg-white', 'bg-red-600');
                    timerElement.classList.replace('text-blue-800', 'text-white');
                    @this.call('selesaiUjian');
                    return;
                }

                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                const formattedTime = (hours < 10 ? "0" + hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes) + ":" + (seconds < 10 ? "0" + seconds : seconds);
                timerElement.innerHTML = formattedTime;
                
                if(distance < 300000) { 
                    if (!timerElement.classList.contains('bg-red-100')) {
                        timerElement.classList.replace('bg-white', 'bg-red-100');
                        timerElement.classList.replace('text-blue-800', 'text-red-700');
                        timerElement.classList.add('animate-pulse');
                    }
                }
            }, 1000);

            // --- LOGIKA ANTI CHEAT ---
            let violationCount = 0;
            const maxViolations = 3;
            const cheatModal = document.getElementById('cheat-modal');
            const violationText = document.getElementById('violation-text');
            const btnMengerti = document.getElementById('btn-mengerti');

            function triggerAntiCheat() {
                // Cegah modal ter-trigger dua kali bersamaan
                if (!cheatModal.classList.contains('hidden')) return;

                violationCount++;
                violationText.innerText = `Jumlah Pelanggaran: ${violationCount} / ${maxViolations}`;
                
                cheatModal.classList.remove('hidden');
                cheatModal.classList.add('flex');

                if (violationCount >= maxViolations) {
                    btnMengerti.innerText = "MENGHENTIKAN UJIAN...";
                    btnMengerti.disabled = true;
                    btnMengerti.classList.add('opacity-50', 'cursor-not-allowed');
                    
                    // Jeda 3 detik biar peserta baca, lalu submit paksa
                    setTimeout(() => {
                        @this.call('selesaiUjian');
                    }, 3000);
                }
            }

            // 1. Deteksi saat pindah Tab Browser / Minimize Browser
            document.addEventListener("visibilitychange", () => {
                if (document.hidden) {
                    triggerAntiCheat();
                }
            });

            // 2. Deteksi saat klik aplikasi lain (Meskipun browser masih terbuka)
            window.addEventListener("blur", () => {
                triggerAntiCheat();
            });

            // Expose function to global scope agar bisa diklik oleh tombol HTML
            window.dismissCheatWarning = function() {
                if (violationCount < maxViolations) {
                    cheatModal.classList.add('hidden');
                    cheatModal.classList.remove('flex');
                }
            }
        });

        // --- KONFIRMASI SELESAI MANUAL ---
        function confirmFinish(unansweredCount) {
            let message = "Apakah Anda yakin ingin menyelesaikan ujian ini? Anda TIDAK BISA kembali lagi setelah menekan tombol ini.";
            if (unansweredCount > 0) {
                message = "⚠️ PERINGATAN: Masih ada " + unansweredCount + " soal yang BELUM DIJAWAB!\n\n" + message;
            }
            if(confirm(message)) {
                @this.call('selesaiUjian');
            }
        }
    </script>
    
    <style>
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</div>