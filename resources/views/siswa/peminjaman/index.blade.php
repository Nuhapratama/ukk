<x-siswa-layout title="Riwayat Peminjaman">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-800">Riwayat Peminjaman</h1>
            <p class="text-sm text-gray-400 mt-0.5">Semua riwayat pinjam buku kamu</p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="flex gap-2 mb-6 flex-wrap">
        @php
            $statuses = ['' => 'Semua', 'menunggu' => 'Menunggu', 'dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'terlambat' => 'Terlambat', 'ditolak' => 'Ditolak'];
        @endphp
        @foreach($statuses as $val => $label)
        <a href="{{ route('siswa.peminjaman.index', $val ? ['status' => $val] : []) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium transition
           {{ request('status') === $val || (request('status') === null && $val === '') ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-emerald-300' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- List --}}
    @forelse($peminjamans as $item)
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
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-3 flex items-center gap-4">
        {{-- Icon --}}
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <div class="text-sm font-medium text-gray-800 truncate">{{ $item->buku->judul }}</div>
            <div class="text-xs text-gray-400 mt-0.5">
                {{ $item->kode_peminjaman }} · Pinjam: {{ $item->tanggal_pinjam?->format('d M Y') }}
            </div>
            @if($item->batas_pengembalian)
            <div class="text-xs {{ $item->status->value === 'terlambat' ? 'text-red-500' : 'text-gray-400' }} mt-0.5">
                Batas: {{ $item->batas_pengembalian->format('d M Y') }}
            </div>
            @endif
        </div>

        {{-- Status & Denda --}}
        <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
            <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $statusColor }}">
                {{ $item->status->label() }}
            </span>
            @if($item->denda > 0)
            <span class="text-xs text-red-500 font-medium">
                Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}
            </span>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="text-sm">Belum ada riwayat peminjaman</p>
        <a href="{{ route('siswa.buku.index') }}" class="text-emerald-600 text-sm hover:underline mt-1 inline-block">Mulai pinjam buku</a>
    </div>
    @endforelse

    <div class="mt-4">{{ $peminjamans->links() }}</div>

</x-siswa-layout>
