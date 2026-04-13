<?php

namespace App\Enums;

enum KondisiBuku: string
{
    case Baik  = 'baik';
    case Rusak = 'rusak';
    case Hilang = 'hilang';

    public function label(): string
    {
        return match($this) {
            KondisiBuku::Baik   => 'Baik',
            KondisiBuku::Rusak  => 'Rusak',
            KondisiBuku::Hilang => 'Hilang',
        };
    }
}
