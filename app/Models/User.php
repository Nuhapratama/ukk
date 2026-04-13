<?php

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'email', 'password',
        'role', 'nama_lengkap', 'alamat', 'telepon',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'role'     => UserRole::class,
    ];

    // Filament: cek akses panel berdasarkan role
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->role === UserRole::Admin;
        }
        if ($panel->getId() === 'siswa') {
            return $this->role === UserRole::Siswa;
        }
        return false;
    }
    // Filament: nama yang tampil di navbar
    public function getFilamentName(): string
    {
        return $this->nama_lengkap ?? $this->username;
    }

    // Relasi: 1 user punya 1 siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    // Relasi: 1 admin bisa proses banyak peminjaman
    public function peminjamansAsAdmin()
    {
        return $this->hasMany(Peminjaman::class, 'admin_id');
    }

    // Relasi: 1 admin bisa proses banyak pengembalian
    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class, 'admin_id');
    }
}
