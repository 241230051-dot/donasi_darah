@extends('layouts.app')

@section('content')

{{-- HERO --}}
<div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl p-8 mb-8 text-white text-center shadow-xl">
    <h1 class="text-4xl font-extrabold mb-2">Setetes Darahmu = Satu Nyawa</h1>
    <p class="text-red-100 text-lg mb-6">Temukan donor darah terdekat di kotamu. Cepat, mudah, dan gratis.</p>

    {{-- STATS --}}
    <div class="flex justify-center gap-8 mt-4">
        <div class="text-center">
            <div class="text-3xl font-extrabold">{{ $donors->count() }}</div>
            <div class="text-red-200 text-sm">Total Donor</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-extrabold">{{ $donors->where('status','tersedia')->count() }}</div>
            <div class="text-red-200 text-sm">Siap Donor</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-extrabold">{{ $donors->pluck('golongan_darah')->unique()->count() }}</div>
            <div class="text-red-200 text-sm">Golongan Darah</div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<form method="GET" action="{{ route('donors.index') }}" class="bg-white rounded-2xl shadow p-5 mb-8">
    <p class="font-bold text-gray-700 mb-3">🔍 Cari Donor</p>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <select name="golongan_darah" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <option value="">Semua Golongan</option>
            @foreach(['A','B','AB','O'] as $gol)
                <option value="{{ $gol }}" {{ request('golongan_darah') == $gol ? 'selected' : '' }}>
                    Golongan {{ $gol }}
                </option>
            @endforeach
        </select>

        <input type="text" name="kota" value="{{ request('kota') }}"
               placeholder="Cari kota..."
               class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">

        <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <option value="">Semua Status</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="tidak_tersedia" {{ request('status') == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-red-600 text-white rounded-lg py-2 text-sm font-semibold hover:bg-red-700 transition">
                Cari
            </button>
            <a href="{{ route('donors.index') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-sm hover:bg-gray-50 transition text-gray-500">
                Reset
            </a>
        </div>
    </div>
</form>

{{-- LIST DONOR --}}
@if($donors->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <div class="text-6xl mb-4">🩸</div>
        <p class="text-xl font-semibold">Belum ada donor yang terdaftar</p>
        <p class="text-sm mt-1">Jadilah yang pertama mendaftar!</p>
        <a href="{{ route('donors.create') }}" class="mt-4 inline-block bg-red-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-red-700 transition">
            Daftar Sekarang
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($donors as $donor)
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">

                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-red-600 font-extrabold text-lg shadow">
                            {{ $donor->golongan_darah }}{{ $donor->rhesus }}
                        </div>
                        <div>
                            <p class="text-white font-bold text-base">{{ $donor->nama }}</p>
                            <p class="text-red-100 text-xs">{{ $donor->umur }} tahun · {{ $donor->kota }}</p>
                        </div>
                    </div>
                    {{-- Status Badge --}}
                    @if($donor->status == 'tersedia')
                        <span class="bg-green-400 text-white text-xs font-bold px-2 py-1 rounded-full">Siap</span>
                    @else
                        <span class="bg-gray-400 text-white text-xs font-bold px-2 py-1 rounded-full">Sibuk</span>
                    @endif
                </div>

                {{-- Card Body --}}
                <div class="p-4">
                    <div class="flex items-center gap-2 text-gray-600 text-sm mb-1">
                        <span>📱</span> <span>{{ $donor->no_hp }}</span>
                    </div>
                    @if($donor->terakhir_donor)
                        <div class="flex items-center gap-2 text-gray-500 text-xs mb-1">
                            <span>📅</span> <span>Terakhir donor: {{ \Carbon\Carbon::parse($donor->terakhir_donor)->format('d M Y') }}</span>
                        </div>
                    @endif
                    @if($donor->keterangan)
                        <p class="text-gray-500 text-xs mt-2 italic line-clamp-2">{{ $donor->keterangan }}</p>
                    @endif
                </div>

                {{-- Card Footer --}}
                <div class="px-4 pb-4 flex gap-2">
                    <a href="{{ route('donors.show', $donor->id) }}"
                       class="flex-1 text-center bg-red-50 text-red-600 text-sm font-semibold py-2 rounded-lg hover:bg-red-100 transition">
                        Detail
                    </a>
                    <a href="{{ route('donors.edit', $donor->id) }}"
                       class="flex-1 text-center bg-yellow-50 text-yellow-600 text-sm font-semibold py-2 rounded-lg hover:bg-yellow-100 transition">
                        Edit
                    </a>
                    <form action="{{ route('donors.destroy', $donor->id) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus data {{ $donor->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 bg-red-50 text-red-400 text-sm font-semibold py-2 rounded-lg hover:bg-red-100 transition">
                            🗑
                        </button>
                    </form>
                </div>

            </div>
        @endforeach
    </div>
@endif

@endsection
