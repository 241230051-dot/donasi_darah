@include('partials.header')

<div class="max-w-6xl mx-auto px-4 py-8">

    <h2 class="text-2xl font-extrabold text-gray-800 mb-6">📊 Dashboard Admin</h2>

    {{-- STATS --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl shadow p-5 text-center border-t-4 border-red-500">
            <div class="text-3xl font-extrabold text-red-600">{{ $totalDonor }}</div>
            <div class="text-gray-500 text-sm mt-1">Total Data Donor</div>
        </div>
        <div class="bg-white rounded-2xl shadow p-5 text-center border-t-4 border-green-500">
            <div class="text-3xl font-extrabold text-green-600">{{ $siapDonor }}</div>
            <div class="text-gray-500 text-sm mt-1">Donor Tersedia</div>
        </div>
        <div class="bg-white rounded-2xl shadow p-5 text-center border-t-4 border-blue-500">
            <div class="text-3xl font-extrabold text-blue-600">{{ $totalPencari }}</div>
            <div class="text-gray-500 text-sm mt-1">Pencari Donor</div>
        </div>
        <div class="bg-white rounded-2xl shadow p-5 text-center border-t-4 border-purple-500">
            <div class="text-3xl font-extrabold text-purple-600">{{ $totalDonorUser }}</div>
            <div class="text-gray-500 text-sm mt-1">Pendonor Terdaftar</div>
        </div>
    </div>

    {{-- MENU AKSI --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('admin.donors.index') }}"
           class="bg-red-600 hover:bg-red-700 text-white rounded-2xl p-6 text-center shadow transition">
            <div class="text-3xl mb-2">🩸</div>
            <div class="font-bold text-lg">Kelola Data Donor</div>
            <div class="text-red-100 text-sm mt-1">Lihat, edit, hapus semua data</div>
        </a>
        <a href="{{ route('admin.donors.create') }}"
           class="bg-white hover:bg-gray-50 text-gray-800 rounded-2xl p-6 text-center shadow border border-gray-100 transition">
            <div class="text-3xl mb-2">➕</div>
            <div class="font-bold text-lg">Tambah Donor Baru</div>
            <div class="text-gray-400 text-sm mt-1">Input data pendonor manual</div>
        </a>
        <div class="bg-white rounded-2xl p-6 text-center shadow border border-gray-100">
            <div class="text-3xl mb-2">👥</div>
            <div class="font-bold text-lg text-gray-800">Total Pengguna</div>
            <div class="text-gray-400 text-sm mt-2">{{ $totalUser }} pengguna terdaftar</div>
        </div>
    </div>

    {{-- TABEL DONOR --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800 text-lg">🩸 Data Donor Terbaru</h3>
            <a href="{{ route('admin.donors.index') }}" class="text-red-600 text-sm font-semibold hover:underline">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b bg-gray-50">
                        <th class="text-left py-3 px-2">Nama</th>
                        <th class="text-left py-3 px-2">Gol. Darah</th>
                        <th class="text-left py-3 px-2">Rumah Sakit</th>
                        <th class="text-left py-3 px-2">Kota</th>
                        <th class="text-left py-3 px-2">Status</th>
                        <th class="text-left py-3 px-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donors as $donor)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-2 font-semibold">{{ $donor->nama }}</td>
                        <td class="py-3 px-2">
                            <span class="bg-red-100 text-red-600 font-bold px-2 py-0.5 rounded text-xs">
                                {{ $donor->golongan_darah }}{{ $donor->rhesus }}
                            </span>
                        </td>
                        <td class="py-3 px-2 text-gray-600 text-xs">{{ $donor->rumah_sakit }}</td>
                        <td class="py-3 px-2 text-gray-500">{{ $donor->kota }}</td>
                        <td class="py-3 px-2">
                            @if($donor->status == 'tersedia')
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">✅ Tersedia</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 text-xs font-bold px-2 py-1 rounded-full">⏸ Tidak</span>
                            @endif
                        </td>
                        <td class="py-3 px-2 flex gap-2">
                            <a href="{{ route('admin.donors.edit', $donor->id) }}"
                               class="text-yellow-600 hover:underline text-xs font-semibold">Edit</a>
                            <form action="{{ route('admin.donors.destroy', $donor->id) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-6 text-center text-gray-400">Belum ada data donor</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('partials.footer')
