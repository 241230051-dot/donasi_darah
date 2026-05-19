@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-2 text-red-600 font-semibold mb-6 hover:underline">
        ← Kembali ke Daftar Donor
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-6 text-white">
            <h2 class="text-2xl font-extrabold">✏️ Edit Data Donor</h2>
            <p class="text-yellow-100 text-sm mt-1">Perbarui informasi donor: <strong>{{ $donor->nama }}</strong></p>
        </div>

        <form action="{{ route('donors.update', $donor->id) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $donor->nama) }}"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('nama') border-red-400 @enderror">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $donor->no_hp) }}"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('no_hp') border-red-400 @enderror">
                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Golongan Darah <span class="text-red-500">*</span></label>
                    <select name="golongan_darah" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        @foreach(['A','B','AB','O'] as $gol)
                            <option value="{{ $gol }}" {{ old('golongan_darah', $donor->golongan_darah) == $gol ? 'selected' : '' }}>{{ $gol }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rhesus <span class="text-red-500">*</span></label>
                    <select name="rhesus" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="+" {{ old('rhesus', $donor->rhesus) == '+' ? 'selected' : '' }}>Positif (+)</option>
                        <option value="-" {{ old('rhesus', $donor->rhesus) == '-' ? 'selected' : '' }}>Negatif (-)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Umur <span class="text-red-500">*</span></label>
                    <input type="number" name="umur" value="{{ old('umur', $donor->umur) }}" min="17" max="65"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('umur') border-red-400 @enderror">
                    @error('umur') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kota <span class="text-red-500">*</span></label>
                    <input type="text" name="kota" value="{{ old('kota', $donor->kota) }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('kota') border-red-400 @enderror">
                    @error('kota') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Ketersediaan</label>
                <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="tersedia" {{ old('status', $donor->status) == 'tersedia' ? 'selected' : '' }}>✅ Tersedia untuk donor</option>
                    <option value="tidak_tersedia" {{ old('status', $donor->status) == 'tidak_tersedia' ? 'selected' : '' }}>⏸ Sedang tidak tersedia</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Terakhir Donor</label>
                <input type="date" name="terakhir_donor" value="{{ old('terakhir_donor', $donor->terakhir_donor) }}"
                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 resize-none">{{ old('keterangan', $donor->keterangan) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-xl transition">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('donors.index') }}"
                   class="px-6 border border-gray-200 text-gray-500 font-semibold py-3 rounded-xl hover:bg-gray-50 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
