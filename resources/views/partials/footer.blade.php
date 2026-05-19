</main>

{{-- FOOTER --}}
<footer class="bg-gray-900 text-white mt-12">
    <div class="max-w-6xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-2xl">🩸</span>
                    <span class="font-extrabold text-lg">DonasiDarah</span>
                </div>
                <p class="text-gray-400 text-sm">Platform penghubung pendonor darah dengan yang membutuhkan. Bersama kita selamatkan nyawa.</p>
            </div>

            {{-- Links --}}
            <div>
                <p class="font-bold text-sm mb-3 text-gray-200">Menu</p>
                <div class="space-y-2 text-sm text-gray-400">
                    @if(Auth::check())
                        @if(Auth::user()->role === 'admin')
                            <p><a href="{{ route('admin.dashboard') }}" class="hover:text-white transition">Dashboard Admin</a></p>
                            <p><a href="{{ route('admin.donors.index') }}" class="hover:text-white transition">Kelola Donor</a></p>
                        @elseif(Auth::user()->role === 'donor')
                            <p><a href="{{ route('donor.dashboard') }}" class="hover:text-white transition">Dashboard Donor</a></p>
                            <p><a href="{{ route('donor.daftar') }}" class="hover:text-white transition">Daftar Donor</a></p>
                        @elseif(Auth::user()->role === 'pencari')
                            <p><a href="{{ route('pencari.dashboard') }}" class="hover:text-white transition">Dashboard</a></p>
                            <p><a href="{{ route('pencari.cari') }}" class="hover:text-white transition">Cari Donor</a></p>
                        @endif
                    @else
                        <p><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></p>
                        <p><a href="{{ route('register') }}" class="hover:text-white transition">Daftar</a></p>
                    @endif
                </div>
            </div>

            {{-- Info --}}
            <div>
                <p class="font-bold text-sm mb-3 text-gray-200">Info Donor Darah</p>
                <div class="space-y-1 text-sm text-gray-400">
                    <p>🩸 Usia minimal 17 tahun</p>
                    <p>⚖️ Berat badan minimal 45 kg</p>
                    <p>📅 Jarak donor minimal 3 bulan</p>
                    <p>❤️ Sehat jasmani dan rohani</p>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-700 mt-6 pt-4 text-center text-gray-500 text-xs">
            <p>© {{ date('Y') }} DonasiDarah — Dibuat dengan ❤️ untuk membantu sesama</p>
        </div>
    </div>
</footer>

</body>
</html>
