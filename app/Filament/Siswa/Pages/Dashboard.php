<?php

namespace App\Filament\Siswa\Pages;

use App\Models\Peminjaman;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?int $navigationSort = 0;
    protected static string $view = 'filament.siswa.pages.dashboard';

    public function getViewData(): array
    {
        $siswa = auth()->user()->siswa;

        $totalPinjam    = $siswa ? Peminjaman::where('siswa_id', $siswa->id)->count() : 0;
        $sedangDipinjam = $siswa ? Peminjaman::where('siswa_id', $siswa->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])->count() : 0;
        $menunggu       = $siswa ? Peminjaman::where('siswa_id', $siswa->id)
            ->where('status', 'menunggu')->count() : 0;
        $terlambat      = $siswa ? Peminjaman::where('siswa_id', $siswa->id)
            ->where('status', 'terlambat')->count() : 0;

        $riwayatTerbaru = $siswa ? Peminjaman::where('siswa_id', $siswa->id)
            ->with('buku')->latest()->take(5)->get() : collect();

        return compact('totalPinjam', 'sedangDipinjam', 'menunggu', 'terlambat', 'riwayatTerbaru');
    }
}
