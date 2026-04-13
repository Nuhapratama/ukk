<?php

namespace App\Filament\Siswa\Pages;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class KoleksiBuku extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Koleksi Buku';
    protected static ?int $navigationSort     = 1;
    protected static string $view             = 'filament.siswa.pages.koleksi-buku';

    public string $search    = '';
    public string $kategori  = '';

    public function getBukusProperty(): Collection
    {
        return Buku::query()
            ->where('stok', '>', 0)
            ->when($this->search, fn($q) => $q->where('judul', 'like', "%{$this->search}%")
                ->orWhere('penulis', 'like', "%{$this->search}%"))
            ->when($this->kategori, fn($q) => $q->where('kategori', $this->kategori))
            ->get();
    }

    public function getKategorisProperty(): Collection
    {
        return Kategori::pluck('nama_kategori');
    }

    public function pinjam(int $bukuId): void
    {
        $siswa = auth()->user()->siswa;
        $buku  = Buku::find($bukuId);

        if (!$siswa || !$buku) return;

        $sudahAda = Peminjaman::where('siswa_id', $siswa->id)
            ->where('buku_id', $bukuId)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->exists();

        if ($sudahAda) {
            Notification::make()->title('Sudah Diajukan')
                ->body('Kamu sudah punya permintaan aktif untuk buku ini.')->warning()->send();
            return;
        }

        Peminjaman::create([
            'kode_peminjaman'    => Peminjaman::generateKode(),
            'siswa_id'           => $siswa->id,
            'buku_id'            => $bukuId,
            'admin_id'           => 1,
            'tanggal_pinjam'     => now(),
            'batas_pengembalian' => now()->addDays(7),
            'status'             => 'menunggu',
        ]);

        Notification::make()->title('Permintaan Terkirim')
            ->body("Permintaan pinjam \"{$buku->judul}\" sedang menunggu persetujuan admin.")
            ->success()->send();
    }
}
