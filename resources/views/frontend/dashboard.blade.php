<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - CBT PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="font-bold text-xl text-blue-600">CBT PMB</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }} ({{ $peserta->no_peserta }})</span>
                    <form action="{{ route('logout.peserta') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-6">Jadwal Ujian Saya</h1>

        @if($jadwals->isEmpty())
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">Belum ada jadwal ujian yang ditugaskan kepada Anda. Silakan hubungi panitia jika ini adalah sebuah kesalahan.</p>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($jadwals as $jadwal)
                    @php
                        $now = now();
                        $status = 'Belum Mulai';
                        $statusColor = 'bg-gray-100 text-gray-800';
                        $canStart = false;

                        if ($now->between($jadwal->waktu_mulai, $jadwal->waktu_selesai)) {
                            $status = 'Berlangsung';
                            $statusColor = 'bg-green-100 text-green-800';
                            $canStart = true;
                        } elseif ($now->gt($jadwal->waktu_selesai)) {
                            $status = 'Selesai';
                            $statusColor = 'bg-red-100 text-red-800';
                        }
                    @endphp

                    <div class="bg-white shadow rounded-lg p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-start mb-4">
                            <h2 class="text-lg font-bold text-gray-900">{{ $jadwal->nama_jadwal }}</h2>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">
                                {{ $status }}
                            </span>
                        </div>
                        
                        <div class="text-sm text-gray-600 mb-4 space-y-2">
                            <p><strong>Paket:</strong> {{ $jadwal->paketUjian->nama_paket ?? '-' }}</p>
                            <p><strong>Waktu Mulai:</strong> {{ $jadwal->waktu_mulai->format('d M Y H:i') }}</p>
                            <p><strong>Waktu Selesai:</strong> {{ $jadwal->waktu_selesai->format('d M Y H:i') }}</p>
                            <p><strong>Durasi:</strong> {{ $jadwal->durasi }} Menit</p>
                        </div>

                        <div class="mt-4">
                            @if($canStart)
                                <a href="{{ route('exam.confirm', $jadwal->id) }}" class="block text-center w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                                    Mulai Ujian
                                </a>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 font-bold py-2 px-4 rounded cursor-not-allowed">
                                    Mulai Ujian
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>