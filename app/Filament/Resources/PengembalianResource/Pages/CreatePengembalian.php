<?php

namespace App\Filament\Resources\PengembalianResource\Pages;

use App\Enums\StatusPeminjaman;
use App\Filament\Resources\PengembalianResource;
use App\Models\Peminjaman;
use Filament\Resources\Pages\CreateRecord;

class CreatePengembalian extends CreateRecord
{
    protected static string $resource = PengembalianResource::class;

    // Setelah pengembalian dibuat:
    // - update status peminjaman jadi dikembalikan
    // - tambah stok buku kembali
    protected function afterCreate(): void
    {
        $peminjaman = Peminjaman::find($this->record->peminjaman_id);
        if (!$peminjaman) return;

        // Update status & tanggal kembali peminjaman
        $peminjaman->update([
            'status'          => StatusPeminjaman::Dikembalikan,
            'tanggal_kembali' => $this->record->tanggal_kembali_aktual,
            'denda'           => $this->record->denda_dibayar,
        ]);

        // Tambah stok buku
        $peminjaman->buku->increment('stok');
    }
}
