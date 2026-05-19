@include('partials.header')

<div class="max-w-2xl mx-auto px-4 py-8">

    <a href="{{ route('pencari.dashboard') }}" class="inline-flex items-center gap-2 text-red-600 font-semibold mb-6 hover:underline text-sm">
        ← Kembali ke Daftar Donor
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-red-500 to-red-700 p-8 text-white text-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-red-600 font-extrabold text-2xl mx-auto mb-3 shadow-lg">
                {{ $donor->golongan_darah }}{{ $donor->rhesus }}
            </div>
            <h2 class="text-2xl font-extrabold">{{ $donor->nama }}</h2>
            <p class="text-red-100 text-sm mt-1">{{ $donor->umur }} tahun · {{ $donor->kota }}</p>
            <span class="mt-3 inline-block bg-green-400 text-white text-sm font-bold px-4 py-1 rounded-full">✅ Siap Donor</span>
        </div>

        {{-- Info Donor --}}
        <div class="p-6">
            <h3 class="font-bold text-gray-800 mb-3">👤 Data Donor</h3>
            <div class="space-y-3 mb-6">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">Golongan Darah</span>
                    <span class="font-bold text-red-600">{{ $donor->golongan_darah }} {{ $donor->rhesus == '+' ? 'Positif' : 'Negatif' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">No. HP / WhatsApp</span>
                    <span class="font-semibold text-gray-800">{{ $donor->no_hp }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">Kota</span>
                    <span class="font-semibold text-gray-800">{{ $donor->kota }}</span>
                </div>
                @if($donor->terakhir_donor)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">Terakhir Donor</span>
                    <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($donor->terakhir_donor)->format('d M Y') }}</span>
                </div>
                @endif
            </div>

            {{-- INFO RUMAH SAKIT --}}
            <div class="bg-red-50 rounded-2xl p-5 mb-4 border border-red-100">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="text-xl">🏥</span> Lokasi Donor di Rumah Sakit
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Nama Rumah Sakit</p>
                        <p class="font-bold text-red-700 text-base">{{ $donor->rumah_sakit }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">📍 Alamat</p>
                        <p class="font-semibold text-gray-700 text-sm">{{ $donor->alamat_rs }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">🕐 Jadwal Donor</p>
                        <p class="font-semibold text-gray-700 text-sm">{{ $donor->jadwal_donor }}</p>
                    </div>
                </div>

                {{-- Tombol Google Maps --}}
                <a href="https://www.google.com/maps/search/{{ urlencode($donor->rumah_sakit . ' ' . $donor->kota) }}"
                   target="_blank"
                   class="mt-4 block text-center bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl transition text-sm">
                    🗺️ Lihat di Google Maps
                </a>
            </div>

            @if($donor->keterangan)
            <div class="bg-gray-50 rounded-xl p-4 mb-4">
                <p class="text-xs text-gray-500 mb-1">📝 Keterangan</p>
                <p class="text-gray-700 text-sm">{{ $donor->keterangan }}</p>
            </div>
            @endif

            {{-- Tombol Hubungi --}}
            <a href="https://wa.me/62{{ ltrim($donor->no_hp, '0') }}?text=Halo%20{{ urlencode($donor->nama) }}%2C%20saya%20membutuhkan%20donor%20darah%20golongan%20{{ $donor->golongan_darah }}{{ $donor->rhesus }}.%20Apakah%20kamu%20bersedia%3F"
               target="_blank"
               class="block text-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl transition">
                💬 Hubungi via WhatsApp
            </a>
        </div>
    </div>
</div>

@include('partials.footer')
