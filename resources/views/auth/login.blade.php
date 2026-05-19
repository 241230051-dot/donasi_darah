<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DonasiDarah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center p-4">

<div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-0 bg-white rounded-3xl shadow-2xl overflow-hidden">

    {{-- KIRI - Ilustrasi --}}
    <div class="bg-gradient-to-br from-red-500 to-red-700 p-10 flex flex-col justify-center items-center text-white">
        <div class="text-7xl mb-6">🩸</div>
        <h1 class="text-3xl font-extrabold mb-3 text-center">DonasiDarah</h1>
        <p class="text-red-100 text-center text-sm leading-relaxed">
            Platform penghubung pendonor darah dengan yang membutuhkan. Satu tetes darahmu bisa menyelamatkan nyawa.
        </p>
        <div class="mt-8 space-y-3 w-full">
            <div class="bg-white/20 rounded-xl p-3 flex items-center gap-3">
                <span class="text-2xl">🏥</span>
                <div>
                    <p class="font-bold text-sm">Terhubung ke Rumah Sakit</p>
                    <p class="text-red-100 text-xs">Temukan lokasi donor terdekat</p>
                </div>
            </div>
            <div class="bg-white/20 rounded-xl p-3 flex items-center gap-3">
                <span class="text-2xl">🔍</span>
                <div>
                    <p class="font-bold text-sm">Cari Donor Cepat</p>
                    <p class="text-red-100 text-xs">Filter golongan darah & kota</p>
                </div>
            </div>
            <div class="bg-white/20 rounded-xl p-3 flex items-center gap-3">
                <span class="text-2xl">❤️</span>
                <div>
                    <p class="font-bold text-sm">Gratis & Mudah</p>
                    <p class="text-red-100 text-xs">Daftar dan langsung gunakan</p>
                </div>
            </div>
        </div>
    </div>

    {{-- KANAN - Form Login --}}
    <div class="p-10 flex flex-col justify-center">
        <h2 class="text-2xl font-extrabold text-gray-800 mb-1">Selamat Datang! 👋</h2>
        <p class="text-gray-400 text-sm mb-6">Masuk ke akun kamu untuk melanjutkan</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="accent-red-500">
                <label for="remember" class="text-sm text-gray-500">Ingat saya</label>
            </div>

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition text-base">
                🔐 Masuk
            </button>
        </form>

        <div class="mt-4 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-red-600 font-bold hover:underline">Daftar sekarang</a>
        </div>

        {{-- Info akun demo --}}
        <div class="mt-6 bg-gray-50 rounded-xl p-4 text-xs text-gray-500 border border-gray-100">
            <p class="font-bold text-gray-600 mb-2">🔑 Akun Demo:</p>
            <p>👑 Admin → admin@donasidarah.com / admin123</p>
            <p>🩸 Donor → donor@donasidarah.com / donor123</p>
            <p>🔍 Pencari → pencari@donasidarah.com / pencari123</p>
        </div>
    </div>

</div>
</body>
</html>
