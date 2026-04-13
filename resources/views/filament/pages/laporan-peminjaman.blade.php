<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 mb-6">
        <x-filament::card>
            <div class="text-sm text-gray-500">Total Peminjaman</div>
            <div class="text-3xl font-bold text-primary-600">
                {{ \App\Models\Peminjaman::count() }}
            </div>
        </x-filament::card>
        <x-filament::card>
            <div class="text-sm text-gray-500">Total Terlambat</div>
            <div class="text-3xl font-bold text-danger-600">
                {{ \App\Models\Peminjaman::where('status', 'terlambat')->count() }}
            </div>
        </x-filament::card>
    </div>

    {{ $this->table }}
</x-filament-panels::page>
