<?php

namespace App\Console\Commands;

use App\Enums\StatusPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Console\Command;

class UpdateStatusTerlambat extends Command
{
    protected $signature   = 'peminjaman:update-terlambat';
    protected $description = 'Update status peminjaman menjadi terlambat jika melewati batas pengembalian';

    public function handle(): void
    {
        $jumlah = Peminjaman::where('status', StatusPeminjaman::Dipinjam)
            ->where('batas_pengembalian', '<', now()->toDateString())
            ->update(['status' => StatusPeminjaman::Terlambat]);

        $this->info("✓ {$jumlah} peminjaman diupdate menjadi terlambat.");
    }
}
