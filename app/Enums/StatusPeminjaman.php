<?php

namespace App\Enums;

enum StatusPeminjaman: string
{
    case Menunggu     = 'menunggu';
    case Dipinjam     = 'dipinjam';
    case Dikembalikan = 'dikembalikan';
    case Terlambat    = 'terlambat';
    case Hilang       = 'hilang';
    case Ditolak      = 'ditolak';

    public function label(): string
    {
        return match($this) {
            StatusPeminjaman::Menunggu     => 'Menunggu',
            StatusPeminjaman::Dipinjam     => 'Dipinjam',
            StatusPeminjaman::Dikembalikan => 'Dikembalikan',
            StatusPeminjaman::Terlambat    => 'Terlambat',
            StatusPeminjaman::Hilang       => 'Hilang',
            StatusPeminjaman::Ditolak      => 'Ditolak',
        };
    }
}
