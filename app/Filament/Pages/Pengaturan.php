<?php

namespace App\Filament\Pages;

use App\Models\Pengaturan as PengaturanModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Pengaturan extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan';
    protected static ?string $navigationGroup = 'Manajemen';
    protected static ?int $navigationSort     = 99;
    protected static string $view             = 'filament.pages.pengaturan';

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = [
            'denda_per_hari'      => PengaturanModel::nilai('denda_per_hari', 1000),
            'denda_flat'          => PengaturanModel::nilai('denda_flat', 5000),
            'denda_rusak'         => PengaturanModel::nilai('denda_rusak', 10000),
            'denda_hilang'        => PengaturanModel::nilai('denda_hilang', 50000),
            'maks_hari_pinjam'    => PengaturanModel::nilai('maks_hari_pinjam', 7),
            'maks_buku_per_siswa' => PengaturanModel::nilai('maks_buku_per_siswa', 3),
        ];
    }

    public function simpan(): void
    {
        PengaturanModel::set('denda_per_hari',      $this->data['denda_per_hari']);
        PengaturanModel::set('denda_flat',          $this->data['denda_flat']);
        PengaturanModel::set('denda_rusak',         $this->data['denda_rusak']);
        PengaturanModel::set('denda_hilang',        $this->data['denda_hilang']);
        PengaturanModel::set('maks_hari_pinjam',    $this->data['maks_hari_pinjam']);
        PengaturanModel::set('maks_buku_per_siswa', $this->data['maks_buku_per_siswa']);

        Notification::make()->title('Pengaturan disimpan')->success()->send();
    }
}
