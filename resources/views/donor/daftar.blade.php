@include('partials.header')

<div class="max-w-2xl mx-auto px-4 py-8">

    <a href="{{ route('donor.dashboard') }}" class="inline-flex items-center gap-2 text-red-600 font-semibold mb-6 hover:underline text-sm">
        ← Kembali ke Dashboard
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 p-6 text-white">
            <h2 class="text-2xl font-extrabold">🩸 Daftar Sebagai Donor</h2>
            <p class="text-red-100 text-sm mt-1">Isi data lengkap termasuk rumah sakit tempat kamu bersedia donor</p>
        </div>

        <form action="{{ route('donor.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            {{-- DATA DIRI --}}
            <div class="border-b pb-4">
                <p class="font-bold text-gray-700 mb-3">👤 Data Diri</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', Auth::user()->name) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('nama') border-red-400 @enderror">
                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Golongan Darah <span class="text-red-500">*</span></label>
                            <select name="golongan_darah" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                                <option value="">-- Pilih --</option>
                                @foreach(['A','B','AB','O'] as $gol)
                                    <option value="{{ $gol }}" {{ old('golongan_darah') == $gol ? 'selected' : '' }}>{{ $gol }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Rhesus <span class="text-red-500">*</span></label>
                            <select name="rhesus" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                                <option value="">-- Pilih --</option>
                                <option value="+" {{ old('rhesus') == '+' ? 'selected' : '' }}>Positif (+)</option>
                                <option value="-" {{ old('rhesus') == '-' ? 'selected' : '' }}>Negatif (-)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Umur <span class="text-red-500">*</span></label>
                            <input type="number" name="umur" value="{{ old('umur') }}" min="17" max="65" placeholder="Umur"
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kota <span class="text-red-500">*</span></label>
                            <input type="text" name="kota" value="{{ old('kota') }}" placeholder="Contoh: Pontianak"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                                <option value="tersedia">✅ Tersedia</option>
                                <option value="tidak_tersedia">⏸ Tidak Tersedia</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DATA RUMAH SAKIT --}}
            <div class="border-b pb-4">
                <p class="font-bold text-gray-700 mb-3">🏥 Rumah Sakit Tempat Donor</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Rumah Sakit <span class="text-red-500">*</span></label>
                        <input type="text" name="rumah_sakit" value="{{ old('rumah_sakit') }}"
                               placeholder="Contoh: RSUD Soedarso Pontianak"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('rumah_sakit') border-red-400 @enderror">
                        @error('rumah_sakit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Rumah Sakit <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat_rs" value="{{ old('alamat_rs') }}"
                               placeholder="Contoh: Jl. Dr. Soedarso No.1, Pontianak"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('alamat_rs') border-red-400 @enderror">
                        @error('alamat_rs') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jadwal Donor <span class="text-red-500">*</span></label>
                        <input type="text" name="jadwal_donor" value="{{ old('jadwal_donor') }}"
                               placeholder="Contoh: Senin-Jumat, 08.00-12.00 WIB"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('jadwal_donor') border-red-400 @enderror">
                        @error('jadwal_donor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- TAMBAHAN --}}
            <div>
                <p class="font-bold text-gray-700 mb-3">📝 Informasi Tambahan</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Terakhir Donor</label>
                        <input type="date" name="terakhir_donor" value="{{ old('terakhir_donor') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan (opsional)</label>
                        <textarea name="keterangan" rows="3" placeholder="Contoh: Bisa dihubungi setelah jam 17.00..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition text-base">
                🩸 Daftar Sebagai Donor
            </button>
        </form>
    </div>
</div>

@include('partials.footer')
