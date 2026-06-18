<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Ujian - CBT PMB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Mencegah user melakukan seleksi teks (copy-paste) -->
    <style>
        body {
            user-select: none;
            -webkit-user-select: none;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Memanggil konten dari komponen Livewire -->
    {{ $slot }}

    @livewireScripts
</body>
</html>