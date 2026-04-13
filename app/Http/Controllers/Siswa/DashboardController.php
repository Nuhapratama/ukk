<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = auth()->user()->siswa;

        $stats = [
            'total'     => Peminjaman::where('siswa_id', $siswa->id)->count(),
            'dipinjam'  => Peminjaman::where('siswa_id', $siswa->id)->whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'menunggu'  => Peminjaman::where('siswa_id', $siswa->id)->where('status', 'menunggu')->count(),
            'terlambat' => Peminjaman::where('siswa_id', $siswa->id)->where('status', 'terlambat')->count(),
        ];

        $riwayat = Peminjaman::where('siswa_id', $siswa->id)
            ->with('buku')
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact('stats', 'riwayat', 'siswa'));
    }
}
