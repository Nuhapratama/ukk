<?php

namespace App\Filament\Resources\PeminjamanResource\Pages;

use App\Filament\Resources\PeminjamanResource;
use App\Models\Buku;
use Filament\Resources\Pages\CreateRecord;

class CreatePeminjaman extends CreateRecord
{
    protected static string $resource = PeminjamanResource::class;

    // Setelah peminjaman dibuat langsung oleh admin (status dipinjam), kurangi stok
    protected function afterCreate(): void
    {
        if ($this->record->status?->value === 'dipinjam') {
            $buku = Buku::find($this->record->buku_id);
            if ($buku && $buku->stok > 0) {
                $buku->decrement('stok');
            }
        }
    }
}
