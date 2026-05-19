@include('partials.header')

<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- WELCOME --}}
    <div class="bg-gradient-to-r from-red-500 to-red-700 rounded-2xl p-6 text-white mb-6 shadow-lg">
        <h2 class="text-2xl font-extrabold">Halo, {{ Auth::user()->name }}! 🩸</h2>
        <p class="text-red-100 mt-1">Terima kasih telah menjadi pahlawan donor darah</p>
    </div>

    {{-- STATUS DONOR --}}
    @if($donor)
    <div class="bg-white rounded-2xl shadow p-6 mb-6">
        <h3 class="font-bold text-gray-800 mb-4 text-lg">📋 Data Donor Saya</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-extrabold text-xl shadow">
                    {{ $donor->golongan_darah }}{{ $donor->rhesus }}
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">{{ $donor->nama }}</p>
                    <p class="text-gray-500 text-sm">{{ $donor->kota }} · {{ $donor->umur }} tahun</p>
                    @if($donor->status == 'tersedia')
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full mt-1 inline-block">✅ Tersedia</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full mt-1 inline-block">⏸ Tidak Tersedia</span>
                    @endif
                </div>
            </div>
            <div class="bg-red-50 rounded-xl p-4">
                <p class="text-sm font-bold text-gray-700 mb-1">🏥 Rumah Sakit Donor</p>
                <p class="font-bold text-red-600">{{ $donor->rumah_sakit }}</p>
                <p class="text-gray-500 text-xs mt-1">📍 {{ $donor->alamat_rs }}</p>
                <p class="text-gray-500 text-xs mt-1">🕐 {{ $donor->jadwal_donor }}</p>
            </div>
        </div>
        <div class="flex gap-3 mt-4">
            <a href="{{ route('donor.edit', $donor->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-5 py-2 rounded-xl transition text-sm">
                ✏️ Edit Data
            </a>
            <form action="{{ route('donor.destroy', $donor->id) }}" method="POST"
                  onsubmit="return confirm('Yakin hapus data donor kamu?')">
                @csrf @method('DELETE')
                <button class="bg-red-100 text-red-600 hover:bg-red-200 font-bold px-5 py-2 rounded-xl transition text-sm">
                    🗑 Hapus
                </button>
            </form>
        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow p-8 mb-6 text-center">
        <div class="text-5xl mb-3">🩸</div>
        <h3 class="font-bold text-gray-800 text-lg mb-2">Belum Terdaftar sebagai Donor</h3>
        <p class="text-gray-500 text-sm mb-4">Daftarkan diri kamu ke rumah sakit dan mulai membantu yang membutuhkan!</p>
        <a href="{{ route('donor.daftar') }}"
           class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl transition inline-block">
            🩸 Daftar Sebagai Donor Sekarang
        </a>
    </div>
    @endif

    {{-- INFO SYARAT DONOR --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-bold text-gray-800 mb-4">📌 Syarat Menjadi Donor Darah</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-red-50 rounded-xl p-3 text-center">
                <div class="text-2xl mb-1">🎂</div>
                <p class="font-bold text-sm text-gray-700">Usia 17-65</p>
                <p class="text-xs text-gray-400">Tahun</p>
            </div>
            <div class="bg-red-50 rounded-xl p-3 text-center">
                <div class="text-2xl mb-1">⚖️</div>
                <p class="font-bold text-sm text-gray-700">Min 45 kg</p>
                <p class="text-xs text-gray-400">Berat badan</p>
            </div>
            <div class="bg-red-50 rounded-xl p-3 text-center">
                <div class="text-2xl mb-1">📅</div>
                <p class="font-bold text-sm text-gray-700">3 Bulan</p>
                <p class="text-xs text-gray-400">Jarak donor</p>
            </div>
            <div class="bg-red-50 rounded-xl p-3 text-center">
                <div class="text-2xl mb-1">❤️</div>
                <p class="font-bold text-sm text-gray-700">Sehat</p>
                <p class="text-xs text-gray-400">Jasmani & rohani</p>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
