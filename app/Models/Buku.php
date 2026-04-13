<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_buku', 'judul', 'penulis', 'penerbit',
        'tahun_terbit', 'kategori', 'isbn', 'jumlah_halaman',
        'deskripsi', 'stok', 'lokasi_rak', 'cover_image',
    ];

    protected $casts = [
        'stok'          => 'integer',
        'jumlah_halaman'=> 'integer',
    ];

    // Relasi: 1 buku bisa dipinjam berkali-kali
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
