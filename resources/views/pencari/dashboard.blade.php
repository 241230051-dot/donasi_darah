@include('partials.header')

<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- WELCOME --}}
    <div class="bg-gradient-to-r from-red-500 to-red-700 rounded-2xl p-6 text-white mb-6 shadow-lg">
        <h2 class="text-2xl font-extrabold">Halo, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-red-100 mt-1">Temukan donor darah dan rumah sakit yang tersedia di kotamu</p>
        <div class="mt-3 bg-white/20 rounded-xl px-4 py-2 inline-block text-sm">
            🩸 <strong>{{ $total }}</strong> donor siap membantu kamu
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('pencari.cari') }}" class="bg-white rounded-2xl shadow p-5 mb-6">
        <p class="font-bold text-gray-700 mb-3">🔍 Cari Donor Darah</p>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <select name="golongan_darah" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                <option value="">Semua Golongan</option>
                @foreach(['A','B','AB','O'] as $gol)
                    <option value="{{ $gol }}" {{ request('golongan_darah') == $gol ? 'selected' : '' }}>Golongan {{ $gol }}</option>
                @endforeach
            </select>
            <input type="text" name="kota" value="{{ request('kota') }}" placeholder="Cari kota..."
                   class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <input type="text" name="rumah_sakit" value="{{ request('rumah_sakit') }}" placeholder="Nama rumah sakit..."
                   class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <button type="submit" class="bg-red-600 text-white rounded-xl py-2.5 text-sm font-semibold hover:bg-red-700 transition">
                🔍 Cari Sekarang
            </button>
        </div>
    </form>

    {{-- DAFTAR DONOR --}}
    <h3 class="font-bold text-gray-800 text-lg mb-4">Donor Tersedia</h3>

    @if($donors->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl shadow text-gray-400">
            <div class="text-5xl mb-3">🩸</div>
            <p class="font-semibold text-lg">Tidak ada donor yang ditemukan</p>
            <p class="text-sm mt-1">Coba ubah filter pencarian</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($donors as $donor)
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition border border-gray-100 overflow-hidden">
                {{-- Header Card --}}
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-4 flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-red-600 font-extrabold text-lg shadow">
                        {{ $donor->golongan_darah }}{{ $donor->rhesus }}
                    </div>
                    <div class="flex-1">
                        <p class="text-white font-bold">{{ $donor->nama }}</p>
                        <p class="text-red-100 text-xs">{{ $donor->umur }} tahun · {{ $donor->kota }}</p>
                    </div>
                    <span class="bg-green-400 text-white text-xs font-bold px-2 py-1 rounded-full">Siap</span>
                </div>
                {{-- Body Card --}}
                <div class="p-4">
                    <div class="bg-red-50 rounded-xl p-3 mb-3">
                        <p class="font-bold text-red-700 text-sm">🏥 {{ $donor->rumah_sakit }}</p>
                        <p class="text-gray-500 text-xs mt-1">📍 {{ $donor->alamat_rs }}</p>
                        <p class="text-gray-500 text-xs mt-1">🕐 {{ $donor->jadwal_donor }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                        <span>📱</span> <span>{{ $donor->no_hp }}</span>
                    </div>
                </div>
                {{-- Footer Card --}}
                <div class="px-4 pb-4">
                    <a href="{{ route('pencari.detail', $donor->id) }}"
                       class="block text-center bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2.5 rounded-xl transition">
                        🏥 Lihat Detail & Lokasi RS
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

@include('partials.footer')
