@php use Illuminate\Support\Facades\Storage; @endphp
<x-filament-panels::page>

    {{-- Search & Filter --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center mb-6">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                <x-heroicon-o-magnifying-glass class="w-4 h-4"/>
            </span>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Cari judul atau penulis..."
                class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
            />
        </div>
        <select
            wire:model.live="kategori"
            class="py-2 px-3 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
        >
            <option value="">Semua Kategori</option>
            @foreach($this->kategoris as $kat)
                <option value="{{ $kat }}">{{ $kat }}</option>
            @endforeach
        </select>
    </div>

    {{-- Empty State --}}
    @if($this->bukus->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-gray-400">
            <x-heroicon-o-book-open class="w-16 h-16 mb-4"/>
            <p class="text-lg font-medium">Tidak ada buku ditemukan</p>
            <p class="text-sm">Coba ubah kata kunci atau kategori pencarian</p>
        </div>
    @else

    {{-- Card Grid --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
        @foreach($this->bukus as $buku)
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition">

            {{-- Cover --}}
            <div class="relative bg-gray-100 h-44 flex items-center justify-center overflow-hidden">
                @if($buku->cover_image)
                    <img
                        src="{{ Storage::disk('public')->url($buku->cover_image) }}"
                        alt="{{ $buku->judul }}"
                        class="h-full w-full object-cover"
                    />
                @else
                    <div class="flex flex-col items-center text-gray-400">
                        <x-heroicon-o-book-open class="w-12 h-12"/>
                        <span class="text-xs mt-1">No Cover</span>
                    </div>
                @endif
                {{-- Badge Kategori --}}
                <span class="absolute top-2 left-2 bg-emerald-500 text-white text-xs px-2 py-0.5 rounded-full">
                    {{ $buku->kategori }}
                </span>
                {{-- Badge Stok --}}
                <span class="absolute top-2 right-2 bg-white text-emerald-600 text-xs px-2 py-0.5 rounded-full border border-emerald-200 font-medium">
                    Stok: {{ $buku->stok }}
                </span>
            </div>

            {{-- Info --}}
            <div class="p-3 flex flex-col flex-1">
                <h3 class="font-semibold text-gray-800 text-sm leading-tight line-clamp-2">
                    {{ $buku->judul }}
                </h3>
                <p class="text-xs text-gray-500 mt-1">{{ $buku->penulis }}</p>
                <p class="text-xs text-gray-400">{{ $buku->penerbit }} · {{ $buku->tahun_terbit }}</p>
                @if($buku->lokasi_rak)
                    <p class="text-xs text-gray-400 mt-1">📍 Rak {{ $buku->lokasi_rak }}</p>
                @endif

                {{-- Tombol Pinjam --}}
                <div class="mt-auto pt-3">
                    @php
                        $siswa = auth()->user()->siswa;
                        $sudahAda = $siswa ? \App\Models\Peminjaman::where('siswa_id', $siswa->id)
                            ->where('buku_id', $buku->id)
                            ->whereIn('status', ['menunggu', 'dipinjam'])
                            ->exists() : false;
                    @endphp

                    @if($sudahAda)
                        <button disabled
                            class="w-full py-1.5 rounded-lg bg-gray-100 text-gray-400 text-xs font-medium cursor-not-allowed">
                            Sudah Diajukan
                        </button>
                    @else
                        <button
                            wire:click="pinjam({{ $buku->id }})"
                            wire:confirm="Ajukan peminjaman buku '{{ addslashes($buku->judul) }}'?"
                            class="w-full py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-medium transition">
                            Pinjam
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

</x-filament-panels::page>
