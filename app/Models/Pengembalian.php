<?php

namespace App\Models;

use App\Enums\KondisiBuku;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';

    protected $fillable = [
        'peminjaman_id', 'admin_id', 'tanggal_kembali_aktual',
        'keterlambatan', 'denda_dibayar', 'kondisi_buku', 'catatan',
    ];

    protected $casts = [
        'tanggal_kembali_aktual' => 'date',
        'keterlambatan'          => 'integer',
        'denda_dibayar'          => 'decimal:2',
        'kondisi_buku'           => KondisiBuku::class,
    ];

    // Relasi: pengembalian milik 1 peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi: diproses oleh 1 admin
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
