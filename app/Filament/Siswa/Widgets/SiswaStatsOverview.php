<?php

namespace App\Filament\Siswa\Widgets;

use App\Models\Peminjaman;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiswaStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $siswa     = auth()->user()->siswa;
        $total     = $siswa ? Peminjaman::where('siswa_id', $siswa->id)->count() : 0;
        $dipinjam  = $siswa ? Peminjaman::where('siswa_id', $siswa->id)->whereIn('status', ['dipinjam', 'terlambat'])->count() : 0;
        $menunggu  = $siswa ? Peminjaman::where('siswa_id', $siswa->id)->where('status', 'menunggu')->count() : 0;
        $terlambat = $siswa ? Peminjaman::where('siswa_id', $siswa->id)->where('status', 'terlambat')->count() : 0;

        return [
            Stat::make('Total Peminjaman', $total)
                ->description('Semua riwayat pinjam')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),
            Stat::make('Sedang Dipinjam', $dipinjam)
                ->description('Belum dikembalikan')
                ->descriptionIcon('heroicon-m-arrow-right-circle')
                ->color('info'),
            Stat::make('Menunggu', $menunggu)
                ->description('Diproses admin')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Terlambat', $terlambat)
                ->description('Melewati batas kembali')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($terlambat > 0 ? 'danger' : 'success'),
        ];
    }
}
