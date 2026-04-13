<x-siswa-layout title="Dashboard">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Halo, {{ auth()->user()->nama_lengkap }} 👋</h1>
        <p class="text-sm text-gray-400 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Pinjam',   'value' => $stats['total'],     'color' => 'text-gray-800'],
            ['label' => 'Sedang Dipinjam','value' => $stats['dipinjam'],  'color' => 'text-blue-600'],
            ['label' => 'Menunggu',       'value' => $stats['menunggu'],  'color' => 'text-yellow-500'],
            ['label' => 'Terlambat',      'value' => $stats['terlambat'], 'color' => $stats['terlambat'] > 0 ? 'text-red-500' : 'text-emerald-500'],
        ] as $stat)
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
        <a href="{{ route('siswa.buku.index') }}"
           class="bg-white border border-gray-200 rounded-xl p-4 flex items-center gap-3 hover:border-emerald-300 hover:shadow-sm transition group">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center group-hover:bg-emerald-100 transition">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-800">Koleksi Buku</div>
                <div class="text-xs text-gray-400">Cari dan pinjam buku</div>
            </div>
            <svg class="w-4 h-4 text-gray-300 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
        <a href="{{ route('siswa.peminjaman.index') }}"
           class="bg-white border border-gray-200 rounded-xl p-4 flex items-center gap-3 hover:border-blue-300 hover:shadow-sm transition group">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center group-hover:bg-blue-100 transition">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-800">Riwayat Peminjaman</div>
                <div class="text-xs text-gray-400">Cek status pinjaman</div>
            </div>
            <svg class="w-4 h-4 text-gray-300 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- Riwayat Terbaru --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700">Peminjaman Terbaru</span>
            <a href="{{ route('siswa.peminjaman.index') }}" class="text-xs text-emerald-600 hover:underline">Lihat semua</a>
        </div>

        @forelse($riwayat as $item)
        <div class="px-5 py-3.5 flex items-center justify-between gap-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 text-sm">📖</div>
                <div class="min-w-0">
                    <div class="text-sm font-medium text-gray-800 truncate">{{ $item->buku->judul }}</div>
                    <div class="text-xs text-gray-400">{{ $item->tanggal_pinjam?->format('d M Y') }}</div>
                </div>
            </div>
            @php
                $statusColor = match($item->status->value) {
                    'menunggu'     => 'bg-yellow-100 text-yellow-700',
                    'dipinjam'     => 'bg-blue-100 text-blue-700',
                    'dikembalikan' => 'bg-green-100 text-green-700',
                    'terlambat'    => 'bg-red-100 text-red-700',
                    'ditolak'      => 'bg-red-100 text-red-700',
                    default        => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <span class="text-xs px-2 py-0.5 rounded-full font-medium flex-shrink-0 {{ $statusColor }}">
                {{ $item->status->label() }}
            </span>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-sm text-gray-400">
            Belum ada riwayat peminjaman.
            <a href="{{ route('siswa.buku.index') }}" class="text-emerald-600 hover:underline ml-1">Mulai pinjam</a>
        </div>
        @endforelse
    </div>

</x-siswa-layout>
