<x-siswa-layout title="Koleksi Buku">

    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Koleksi Buku</h1>
        <p class="text-sm text-gray-400 mt-0.5">Pilih buku yang ingin kamu pinjam</p>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('siswa.buku.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari judul atau penulis..."
                class="w-full pl-9 pr-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <select name="kategori" class="py-2.5 px-3 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
            Cari
        </button>
        @if(request('search') || request('kategori'))
        <a href="{{ route('siswa.buku.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
            Reset
        </a>
        @endif
    </form>

    {{-- Grid --}}
    @if($bukus->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <p class="text-sm">Tidak ada buku ditemukan</p>
    </div>
    @else
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @foreach($bukus as $buku)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
            {{-- Cover --}}
            <div class="relative bg-gray-100 h-44 overflow-hidden">
                @if($buku->cover_image)
                    <img src="{{ Storage::disk('public')->url($buku->cover_image) }}"
                         alt="{{ $buku->judul }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                @endif
                <span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-1.5 py-0.5 rounded-md font-medium">
                    {{ $buku->kategori }}
                </span>
            </div>

            {{-- Info --}}
            <div class="p-3 flex flex-col flex-1">
                <h3 class="text-sm font-semibold text-gray-800 leading-tight line-clamp-2">{{ $buku->judul }}</h3>
                <p class="text-xs text-gray-500 mt-1">{{ $buku->penulis }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Stok: {{ $buku->stok }}</p>

                <div class="mt-auto pt-3">
                    @if(in_array($buku->id, $sudahDiajukan))
                        <span class="w-full block text-center py-1.5 rounded-lg bg-gray-100 text-gray-400 text-xs font-medium">
                            Sudah Diajukan
                        </span>
                    @else
                        <form method="POST" action="{{ route('siswa.buku.pinjam', $buku) }}"
                              onsubmit="return confirm('Ajukan peminjaman buku ini?')">
                            @csrf
                            <button type="submit"
                                class="w-full py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition">
                                Pinjam
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $bukus->links() }}
    </div>
    @endif

</x-siswa-layout>
