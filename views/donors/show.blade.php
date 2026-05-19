@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto">

    <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-2 text-red-600 font-semibold mb-6 hover:underline">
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
            @if($donor->status == 'tersedia')
                <span class="mt-3 inline-block bg-green-400 text-white text-sm font-bold px-4 py-1 rounded-full">✅ Siap Donor</span>
            @else
                <span class="mt-3 inline-block bg-gray-400 text-white text-sm font-bold px-4 py-1 rounded-full">⏸ Tidak Tersedia</span>
            @endif
        </div>

        {{-- Detail --}}
        <div class="p-6 space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Golongan Darah</span>
                <span class="font-bold text-red-600 text-lg">{{ $donor->golongan_darah }} {{ $donor->rhesus == '+' ? 'Positif' : 'Negatif' }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <span class="text-gray-500 text-sm">No. HP / WhatsApp</span>
                <span class="font-semibold text-gray-800">{{ $donor->no_hp }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Kota</span>
                <span class="font-semibold text-gray-800">{{ $donor->kota }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Umur</span>
                <span class="font-semibold text-gray-800">{{ $donor->umur }} tahun</span>
            </div>
            @if($donor->terakhir_donor)
                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">Terakhir Donor</span>
                    <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($donor->terakhir_donor)->format('d M Y') }}</span>
                </div>
            @endif
            @if($donor->keterangan)
                <div class="py-3 border-b border-gray-100">
                    <p class="text-gray-500 text-sm mb-1">Keterangan</p>
                    <p class="text-gray-800 text-sm">{{ $donor->keterangan }}</p>
                </div>
            @endif
            <div class="flex justify-between items-center py-3">
                <span class="text-gray-500 text-sm">Terdaftar sejak</span>
                <span class="text-gray-500 text-sm">{{ $donor->created_at->format('d M Y') }}</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 pb-6 flex gap-3">
            <a href="{{ route('donors.edit', $donor->id) }}"
               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-xl transition">
                ✏️ Edit Data
            </a>
            <form action="{{ route('donors.destroy', $donor->id) }}" method="POST"
                  onsubmit="return confirm('Yakin hapus data {{ $donor->nama }}?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-5 bg-red-100 text-red-600 font-bold py-3 rounded-xl hover:bg-red-200 transition">
                    🗑 Hapus
                </button>
            </form>
        </div>

    </div>
</div>

@endsection
