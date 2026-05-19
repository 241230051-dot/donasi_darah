@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Back --}}
    <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-2 text-red-600 font-semibold mb-6 hover:underline">
        ← Kembali ke Daftar Donor
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-red-600 to-red-700 p-6 text-white">
            <h2 class="text-2xl font-extrabold">🩸 Daftar Sebagai Donor</h2>
            <p class="text-red-100 text-sm mt-1">Isi data di bawah ini untuk bergabung sebagai pendonor darah</p>
        </div>

        {{-- Form --}}
        <form action="{{ route('donors.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       placeholder="Contoh: Budi Santoso"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('nama') border-red-400 @enderror">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- No HP --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                       placeholder="Contoh: 08123456789"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('no_hp') border-red-400 @enderror">
                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Golongan Darah & Rhesus --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Golongan Darah <span class="text-red-500">*</span></label>
                    <select name="golongan_darah"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('golongan_darah') border-red-400 @enderror">
                        <option value="">-- Pilih --</option>
                        @foreach(['A','B','AB','O'] as $gol)
                            <option value="{{ $gol }}" {{ old('golongan_darah') == $gol ? 'selected' : '' }}>{{ $gol }}</option>
                        @endforeach
                    </select>
                    @error('golongan_darah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rhesus <span class="text-red-500">*</span></label>
                    <select name="rhesus"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('rhesus') border-red-400 @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="+" {{ old('rhesus') == '+' ? 'selected' : '' }}>Positif (+)</option>
                        <option value="-" {{ old('rhesus') == '-' ? 'selected' : '' }}>Negatif (-)</option>
                    </select>
                    @error('rhesus') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Umur & Kota --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Umur <span class="text-red-500">*</span></label>
                    <input type="number" name="umur" value="{{ old('umur') }}" min="17" max="65"
                           placeholder="Minimal 17 tahun"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('umur') border-red-400 @enderror">
                    @error('umur') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="kota" value="{{ old('kota') }}"
                           placeholder="Contoh: Pontianak"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('kota') border-red-400 @enderror">
                    @error('kota') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Ketersediaan <span class="text-red-500">*</span></label>
                <select name="status"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>✅ Tersedia untuk donor</option>
                    <option value="tidak_tersedia" {{ old('status') == 'tidak_tersedia' ? 'selected' : '' }}>⏸ Sedang tidak tersedia</option>
                </select>
            </div>

            {{-- Terakhir Donor --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Terakhir Donor (opsional)</label>
                <input type="date" name="terakhir_donor" value="{{ old('terakhir_donor') }}"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan (opsional)</label>
                <textarea name="keterangan" rows="3"
                          placeholder="Contoh: Bisa dihubungi setelah jam 5 sore..."
                          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none">{{ old('keterangan') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition text-base">
                🩸 Daftar Sebagai Donor
            </button>
        </form>
    </div>
</div>

@endsection
