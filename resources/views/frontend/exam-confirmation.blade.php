<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Ujian - {{ $jadwal->nama_jadwal }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-lg shadow-lg max-w-lg w-full border-t-4 border-blue-600">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi Ujian</h1>
        <p class="text-gray-600 mb-6">Anda akan memulai sesi ujian berikut. Waktu akan mulai berjalan setelah Anda menekan tombol "Mulai Kerjakan".</p>

        <div class="bg-gray-50 p-4 rounded border mb-6">
            <p class="mb-2"><strong>Mata Ujian:</strong> <br> {{ $jadwal->nama_jadwal }}</p>
            <p class="mb-2"><strong>Paket Soal:</strong> <br> {{ $jadwal->paketUjian->nama_paket ?? '-' }}</p>
            <p class="mb-2"><strong>Durasi:</strong> <br> {{ $jadwal->durasi }} Menit</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('exam.start', $jadwal->id) }}" method="POST">
            @csrf
            
            @if(!empty($jadwal->pin))
                <div class="mb-6">
                    <label for="pin" class="block text-gray-700 text-sm font-bold mb-2">Masukkan PIN Ujian</label>
                    <input type="text" name="pin" id="pin" required placeholder="Tanyakan kepada pengawas"
                        class="shadow appearance-none border rounded w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 text-center text-lg tracking-widest font-mono">
                </div>
            @endif

            <div class="flex items-center justify-between space-x-4">
                <a href="{{ route('dashboard.peserta') }}" class="w-1/3 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded transition duration-150">
                    Batal
                </a>
                <button type="submit" class="w-2/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                    Mulai Kerjakan
                </button>
            </div>
        </form>
    </div>

</body>
</html>