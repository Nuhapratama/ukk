<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query()->where('stok', '>', 0);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', "%{$request->search}%")
                  ->orWhere('penulis', 'like', "%{$request->search}%");
            });
        }

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $bukus     = $query->latest()->paginate(12)->withQueryString();
        $kategoris = Kategori::pluck('nama_kategori');
        $siswa     = auth()->user()->siswa;

        // Ambil buku yang sudah diajukan siswa ini
        $sudahDiajukan = Peminjaman::where('siswa_id', $siswa->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->pluck('buku_id')
            ->toArray();

        return view('siswa.buku.index', compact('bukus', 'kategoris', 'sudahDiajukan'));
    }

    public function pinjam(Buku $buku)
    {
        $siswa = auth()->user()->siswa;

        $sudahAda = Peminjaman::where('siswa_id', $siswa->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah punya permintaan aktif untuk buku ini.');
        }

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        // Cek batas maksimal buku per siswa
        $maksBuku = (int) \App\Models\Pengaturan::nilai('maks_buku_per_siswa', 3);
        $sedangDipinjam = \App\Models\Peminjaman::where('siswa_id', $siswa->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->count();

        if ($sedangDipinjam >= $maksBuku) {
            return back()->with('error', "Kamu sudah mencapai batas maksimal {$maksBuku} buku yang bisa dipinjam sekaligus.");
        }

        Peminjaman::create([
            'kode_peminjaman'    => Peminjaman::generateKode(),
            'siswa_id'           => $siswa->id,
            'buku_id'            => $buku->id,
            'admin_id'           => User::where('role', UserRole::Admin)->value('id') ?? 1,
            'tanggal_pinjam'     => now(),
            'batas_pengembalian' => now()->addDays((int)\App\Models\Pengaturan::nilai('maks_hari_pinjam', 7)),
            'status'             => 'menunggu',
        ]);

        return back()->with('success', "Permintaan pinjam \"{$buku->judul}\" berhasil dikirim. Menunggu persetujuan admin.");
    }
}
