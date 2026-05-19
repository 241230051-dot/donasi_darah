<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - DonasiDarah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center p-4">

<div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-0 bg-white rounded-3xl shadow-2xl overflow-hidden">

    {{-- KIRI --}}
    <div class="bg-gradient-to-br from-red-500 to-red-700 p-10 flex flex-col justify-center items-center text-white">
        <div class="text-7xl mb-6">🩸</div>
        <h1 class="text-3xl font-extrabold mb-3">Bergabung!</h1>
        <p class="text-red-100 text-center text-sm">Pilih peranmu dan mulai membantu sesama hari ini.</p>

        <div class="mt-8 space-y-4 w-full">
            <div class="bg-white/20 rounded-2xl p-4 text-center">
                <div class="text-3xl mb-2">🩸</div>
                <p class="font-bold">Sebagai Donor</p>
                <p class="text-red-100 text-xs mt-1">Daftarkan diri ke rumah sakit dan bantu orang yang membutuhkan darah</p>
            </div>
            <div class="bg-white/20 rounded-2xl p-4 text-center">
                <div class="text-3xl mb-2">🔍</div>
                <p class="font-bold">Sebagai Pencari</p>
                <p class="text-red-100 text-xs mt-1">Temukan donor darah di rumah sakit terdekat dengan cepat</p>
            </div>
        </div>
    </div>

    {{-- KANAN - Form --}}
    <div class="p-10 flex flex-col justify-center overflow-y-auto">
        <h2 class="text-2xl font-extrabold text-gray-800 mb-1">Buat Akun Baru</h2>
        <p class="text-gray-400 text-sm mb-6">Isi data di bawah untuk mendaftar</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            {{-- PILIH ROLE --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar sebagai <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="donor" class="hidden peer" {{ old('role') == 'donor' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-red-500 peer-checked:bg-red-50 rounded-xl p-3 text-center transition">
                            <div class="text-2xl mb-1">🩸</div>
                            <p class="font-bold text-sm text-gray-700">Pendonor</p>
                            <p class="text-xs text-gray-400 mt-0.5">Mau mendonor darah</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="pencari" class="hidden peer" {{ old('role') == 'pencari' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-red-500 peer-checked:bg-red-50 rounded-xl p-3 text-center transition">
                            <div class="text-2xl mb-1">🔍</div>
                            <p class="font-bold text-sm text-gray-700">Pencari</p>
                            <p class="text-xs text-gray-400 mt-0.5">Butuh donor darah</p>
                        </div>
                    </label>
                </div>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition">
                ✅ Daftar Sekarang
            </button>
        </form>

        <div class="mt-4 text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-red-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>
