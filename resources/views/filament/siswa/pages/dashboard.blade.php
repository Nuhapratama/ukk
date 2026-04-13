<x-filament-panels::page>
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-semibold text-gray-800">
            Halo, {{ auth()->user()->nama_lengkap }}
        </h1>
        <p class="text-sm text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Stats: 2 kolom, 2 baris --}}
    <div class="grid grid-cols-2 gap-3">
        @foreach([
            ['label' => 'Total Peminjaman', 'value' => $totalPinjam,    'color' => 'text-gray-800'],
            ['label' => 'Sedang Dipinjam',  'value' => $sedangDipinjam, 'color' => 'text-blue-600'],
            ['label' => 'Menunggu',         'value' => $menunggu,       'color' => 'text-yellow-500'],
            ['label' => 'Terlambat',        'value' => $terlambat,      'color' => $terlambat > 0 ? 'text-red-500' : 'text-green-500'],
        ] as $stat)
        <div class="bg-gray-50 rounded-xl p-4">
            <div class="{{ $stat['color'] }} text-2xl font-bold">{{ $stat['value'] }}</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-2 gap-3">
        <a href="/siswa/koleksi-buku"
           class="bg-gray-50 rounded-xl p-4 hover:bg-emerald-50 transition">
            <div class="text-lg mb-1">🔍</div>
            <div class="text-sm font-medium text-gray-800">Koleksi Buku</div>
            <div class="text-xs text-gray-400">Cari & pinjam buku</div>
        </a>
        <a href="/siswa/peminjamans"
           class="bg-gray-50 rounded-xl p-4 hover:bg-blue-50 transition">
            <div class="text-lg mb-1">📋</div>
            <div class="text-sm font-medium text-gray-800">Riwayat</div>
            <div class="text-xs text-gray-400">Status pinjaman kamu</div>
        </a>
    </div>

    {{-- Riwayat Terbaru --}}
    @if($riwayatTerbaru->count() > 0)
    <div>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700">Terbaru</span>
            <a href="/siswa/peminjamans" class="text-xs text-emerald-500 hover:underline">Lihat semua</a>
        </div>
        <div class="space-y-2">
            @foreach($riwayatTerbaru as $pinjam)
            <div class="bg-gray-50 rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                <div class="text-sm text-gray-700 truncate">
                    {{ Str::limit($pinjam->buku->judul, 32) }}
                </div>
                <span @class([
                    'text-xs px-2 py-0.5 rounded-full font-medium flex-shrink-0',
                    'bg-yellow-100 text-yellow-600'  => $pinjam->status->value === 'menunggu',
                    'bg-blue-100 text-blue-600'      => $pinjam->status->value === 'dipinjam',
                    'bg-green-100 text-green-600'    => $pinjam->status->value === 'dikembalikan',
                    'bg-red-100 text-red-600'        => in_array($pinjam->status->value, ['terlambat', 'ditolak']),
                    'bg-gray-100 text-gray-500'      => $pinjam->status->value === 'hilang',
                ])>{{ $pinjam->status->label() }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-gray-50 rounded-xl p-6 text-center">
        <p class="text-sm text-gray-400">Belum ada riwayat peminjaman.</p>
        <a href="/siswa/koleksi-buku" class="text-xs text-emerald-500 hover:underline mt-1 inline-block">Mulai pinjam</a>
    </div>
    @endif

</div>
</x-filament-panels::page>
