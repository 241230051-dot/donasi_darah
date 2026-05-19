<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DonasiDarah - Setetes Darahmu, Nyawa Seseorang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-red-600 shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('donors.index') }}" class="flex items-center gap-2">
                <span class="text-2xl">🩸</span>
                <span class="text-white font-extrabold text-xl tracking-tight">DonasiDarah</span>
            </a>
            <a href="{{ route('donors.create') }}"
               class="bg-white text-red-600 font-bold px-4 py-2 rounded-full text-sm hover:bg-red-50 transition">
                + Daftar Donor
            </a>
        </div>
    </nav>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-red-700 text-white text-center py-4 mt-12 text-sm">
        <p>🩸 DonasiDarah — Dibuat dengan ❤️ untuk membantu sesama</p>
    </footer>

</body>
</html>
