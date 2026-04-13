<?php

namespace App\Models;

use App\Enums\StatusSiswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nis', 'kelas',
        'jurusan', 'tanggal_lahir', 'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'status'        => StatusSiswa::class,
    ];

    // Relasi: siswa milik 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: 1 siswa bisa punya banyak peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
