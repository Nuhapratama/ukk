<?php

namespace App\Enums;

enum StatusSiswa: string
{
    case Aktif  = 'aktif';
    case Lulus  = 'lulus';
    case Keluar = 'keluar';

    public function label(): string
    {
        return match($this) {
            StatusSiswa::Aktif  => 'Aktif',
            StatusSiswa::Lulus  => 'Lulus',
            StatusSiswa::Keluar => 'Keluar',
        };
    }
}
