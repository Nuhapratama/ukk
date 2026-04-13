<?php

namespace App\Filament\Widgets;

use App\Enums\StatusPeminjaman;
use App\Models\Peminjaman;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PeminjamanTerbaruTable extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Peminjaman Terbaru')
            ->query(Peminjaman::query()->with(['siswa.user', 'buku'])->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('kode_peminjaman')->label('Kode'),
                Tables\Columns\TextColumn::make('siswa.user.nama_lengkap')->label('Siswa'),
                Tables\Columns\TextColumn::make('buku.judul')->label('Buku')->limit(30),
                Tables\Columns\TextColumn::make('tanggal_pinjam')->label('Tgl Pinjam')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('batas_pengembalian')->label('Batas Kembali')->date('d/m/Y'),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => $state instanceof StatusPeminjaman ? $state->label() : $state)
                    ->colors([
                        'info'    => 'dipinjam',
                        'success' => 'dikembalikan',
                        'danger'  => 'terlambat',
                        'warning' => 'hilang',
                    ]),
            ]);
    }
}
