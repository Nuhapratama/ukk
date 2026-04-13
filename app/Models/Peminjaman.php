<?php

namespace App\Models;

use App\Enums\StatusPeminjaman;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'kode_peminjaman', 'siswa_id', 'buku_id', 'admin_id',
        'tanggal_pinjam', 'tanggal_kembali', 'batas_pengembalian',
        'status', 'denda', 'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam'      => 'date',
        'tanggal_kembali'     => 'date',
        'batas_pengembalian'  => 'date',
        'status'              => StatusPeminjaman::class,
        'denda'               => 'decimal:2',
    ];

    // Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi ke buku
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Relasi ke admin (user)
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Relasi: 1 peminjaman punya 1 pengembalian
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    // Generate kode otomatis: PMJ-20260412-0001
    public static function generateKode(): string
    {
        $prefix = 'PMJ-' . date('Ymd') . '-';
        $last = static::where('kode_peminjaman', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $seq = $last ? (int) substr($last->kode_peminjaman, -4) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
