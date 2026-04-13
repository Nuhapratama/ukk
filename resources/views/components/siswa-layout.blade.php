<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-2 font-semibold text-gray-800">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Perpustakaan
            </a>

            <div class="hidden sm:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('siswa.dashboard') }}"
                   class="{{ request()->routeIs('siswa.dashboard') ? 'text-emerald-600 border-b-2 border-emerald-500 pb-0.5' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Dashboard
                </a>
                <a href="{{ route('siswa.buku.index') }}"
                   class="{{ request()->routeIs('siswa.buku.*') ? 'text-emerald-600 border-b-2 border-emerald-500 pb-0.5' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Koleksi Buku
                </a>
                <a href="{{ route('siswa.peminjaman.index') }}"
                   class="{{ request()->routeIs('siswa.peminjaman.*') ? 'text-emerald-600 border-b-2 border-emerald-500 pb-0.5' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Peminjaman
                </a>
                <a href="{{ route('siswa.profil.index') }}"
                   class="{{ request()->routeIs('siswa.profil.*') ? 'text-emerald-600 border-b-2 border-emerald-500 pb-0.5' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Profil
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->nama_lengkap }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-400 hover:text-red-500 transition">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        {{ session('error') }}
    </div>
</div>
@endif

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{ $slot }}
</main>

</body>
</html>
