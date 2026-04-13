<x-filament-panels::page>
<div class="max-w-xl space-y-6">

    {{-- Denda Keterlambatan --}}
    <x-filament::card>
        <div class="p-1 space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Denda Keterlambatan</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Rumus: <span class="font-mono bg-gray-100 dark:bg-gray-700 px-1 rounded">denda_flat + (hari × denda_per_hari)</span>
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Denda Flat (Rp)</label>
                    <input type="number" wire:model="data.denda_flat" min="0" step="500"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <p class="text-xs text-gray-400 mt-1">Dikenakan sekali saat terlambat</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Denda per Hari (Rp)</label>
                    <input type="number" wire:model="data.denda_per_hari" min="0" step="500"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <p class="text-xs text-gray-400 mt-1">Dikalikan jumlah hari terlambat</p>
                </div>
            </div>

            {{-- Preview kalkulasi --}}
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3 text-xs text-gray-500 space-y-1">
                <p class="font-medium text-gray-600 dark:text-gray-300">Contoh kalkulasi (terlambat 3 hari):</p>
                <p>= Rp {{ number_format($data['denda_flat'] ?? 0, 0, ',', '.') }} + (3 × Rp {{ number_format($data['denda_per_hari'] ?? 0, 0, ',', '.') }})</p>
                <p class="font-semibold text-gray-700 dark:text-gray-200">
                    = Rp {{ number_format(($data['denda_flat'] ?? 0) + (3 * ($data['denda_per_hari'] ?? 0)), 0, ',', '.') }}
                </p>
            </div>
        </div>
    </x-filament::card>

    {{-- Denda Kondisi Buku --}}
    <x-filament::card>
        <div class="p-1 space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Denda Kondisi Buku</h3>
                <p class="text-xs text-gray-400 mt-0.5">Denda tambahan berdasarkan kondisi buku saat dikembalikan</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                        Buku Rusak (Rp)
                    </label>
                    <input type="number" wire:model="data.denda_rusak" min="0" step="1000"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                        Buku Hilang (Rp)
                    </label>
                    <input type="number" wire:model="data.denda_hilang" min="0" step="1000"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3 text-xs text-gray-500">
                <p class="font-medium text-gray-600 dark:text-gray-300 mb-1">Contoh total denda (terlambat 3 hari, buku rusak):</p>
                <p>= keterlambatan + denda rusak</p>
                <p class="font-semibold text-gray-700 dark:text-gray-200">
                    = Rp {{ number_format(($data['denda_flat'] ?? 0) + (3 * ($data['denda_per_hari'] ?? 0)) + ($data['denda_rusak'] ?? 0), 0, ',', '.') }}
                </p>
            </div>
        </div>
    </x-filament::card>

    {{-- Peminjaman --}}
    <x-filament::card>
        <div class="p-1 space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Pengaturan Peminjaman</h3>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Maks Hari Pinjam</label>
                    <input type="number" wire:model="data.maks_hari_pinjam" min="1" max="30"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Maks Buku per Siswa</label>
                    <input type="number" wire:model="data.maks_buku_per_siswa" min="1" max="10"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
        </div>
    </x-filament::card>

    <div class="flex justify-end">
        <x-filament::button wire:click="simpan" size="lg">
            Simpan Pengaturan
        </x-filament::button>
    </div>

</div>
</x-filament-panels::page>
