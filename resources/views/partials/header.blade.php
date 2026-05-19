<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DonasiDarah - @yield('title', 'Setetes Darahmu = Satu Nyawa')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

{{-- NAVBAR ADMIN --}}
@if(Auth::check() && Auth::user()->role === 'admin')
<nav class="bg-gray-900 text-white px-6 py-4 flex items-center justify-between shadow-lg sticky top-0 z-50">
    <div class="flex items-center gap-2">
        <span class="text-2xl">🩸</span>
        <span class="font-extrabold text-lg">DonasiDarah</span>
        <span class="bg-red-600 text-xs font-bold px-2 py-0.5 rounded-full ml-1">ADMIN</span>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-300 hover:text-white transition">Dashboard</a>
        <a href="{{ route('admin.donors.index') }}" class="text-sm text-gray-300 hover:text-white transition">Kelola Donor</a>
        <a href="{{ route('admin.donors.create') }}" class="text-sm text-gray-300 hover:text-white transition">Tambah Donor</a>
        <div class="flex items-center gap-2 ml-4">
            <span class="text-sm text-gray-400">👑 {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1.5 rounded-lg transition">Logout</button>
            </form>
        </div>
    </div>
</nav>

{{-- NAVBAR DONOR --}}
@elseif(Auth::check() && Auth::user()->role === 'donor')
<nav class="bg-red-600 text-white px-6 py-4 flex items-center justify-between shadow-lg sticky top-0 z-50">
    <div class="flex items-center gap-2">
        <span class="text-2xl">🩸</span>
        <span class="font-extrabold text-lg">DonasiDarah</span>
        <span class="bg-white text-red-600 text-xs font-bold px-2 py-0.5 rounded-full ml-1">DONOR</span>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('donor.dashboard') }}" class="text-sm text-red-100 hover:text-white transition">Dashboard</a>
        <a href="{{ route('donor.daftar') }}" class="text-sm text-red-100 hover:text-white transition">Daftar Donor</a>
        <div class="flex items-center gap-2 ml-4">
            <span class="text-sm text-red-100">🩸 {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-white text-red-600 hover:bg-red-50 text-sm font-bold px-3 py-1.5 rounded-lg transition">Logout</button>
            </form>
        </div>
    </div>
</nav>

{{-- NAVBAR PENCARI --}}
@elseif(Auth::check() && Auth::user()->role === 'pencari')
<nav class="bg-red-600 text-white px-6 py-4 flex items-center justify-between shadow-lg sticky top-0 z-50">
    <div class="flex items-center gap-2">
        <span class="text-2xl">🩸</span>
        <span class="font-extrabold text-lg">DonasiDarah</span>
        <span class="bg-white text-red-600 text-xs font-bold px-2 py-0.5 rounded-full ml-1">PENCARI</span>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('pencari.dashboard') }}" class="text-sm text-red-100 hover:text-white transition">Dashboard</a>
        <a href="{{ route('pencari.cari') }}" class="text-sm text-red-100 hover:text-white transition">Cari Donor</a>
        <div class="flex items-center gap-2 ml-4">
            <span class="text-sm text-red-100">🔍 {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-white text-red-600 hover:bg-red-50 text-sm font-bold px-3 py-1.5 rounded-lg transition">Logout</button>
            </form>
        </div>
    </div>
</nav>
@endif

{{-- FLASH MESSAGE --}}
@if(session('success'))
<div class="max-w-6xl mx-auto px-4 mt-4 w-full">
    <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
        <span>✅</span> <span>{{ session('success') }}</span>
    </div>
</div>
@endif

<main class="flex-1">
