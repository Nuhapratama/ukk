<?php

namespace App\Filament\Widgets;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalBuku      = Buku::count();
        $totalSiswa     = Siswa::where('status', 'aktif')->count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $terlambat      = Peminjaman::where('status', 'terlambat')->count();
        $totalDenda     = Peminjaman::sum('denda');

        return [
            Stat::make('Total Buku', $totalBuku)
                ->description('Koleksi buku perpustakaan')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),

            Stat::make('Siswa Aktif', $totalSiswa)
                ->description('Siswa terdaftar aktif')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success'),

            Stat::make('Total Peminjaman', $totalPeminjaman)
                ->description("{$sedangDipinjam} sedang dipinjam")
                ->descriptionIcon('heroicon-m-arrow-right-circle')
                ->color('info'),

            Stat::make('Terlambat', $terlambat)
                ->description('Melewati batas pengembalian')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($terlambat > 0 ? 'danger' : 'success'),

            Stat::make('Total Denda', 'Rp ' . number_format($totalDenda, 0, ',', '.'))
                ->description('Akumulasi denda')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning'),
        ];
    }
}
