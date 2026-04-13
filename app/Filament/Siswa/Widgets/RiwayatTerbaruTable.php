<?php

namespace App\Filament\Siswa\Widgets;

use App\Enums\StatusPeminjaman;
use App\Models\Peminjaman;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RiwayatTerbaruTable extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $siswa = auth()->user()->siswa;

        return $table
            ->heading('Riwayat Peminjaman Saya')
            ->query(
                $siswa
                    ? Peminjaman::query()->where('siswa_id', $siswa->id)->with('buku')->latest()->limit(5)
                    : Peminjaman::query()->whereRaw('0=1')
            )
            ->columns([
                Tables\Columns\TextColumn::make('kode_peminjaman')->label('Kode'),
                Tables\Columns\TextColumn::make('buku.judul')->label('Judul Buku')->limit(35),
                Tables\Columns\TextColumn::make('tanggal_pinjam')->label('Tgl Pinjam')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('batas_pengembalian')->label('Batas Kembali')->date('d/m/Y'),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => $state instanceof StatusPeminjaman ? $state->label() : $state)
                    ->colors([
                        'gray'    => 'menunggu',
                        'info'    => 'dipinjam',
                        'success' => 'dikembalikan',
                        'danger'  => 'terlambat',
                        'warning' => 'hilang',
                    ]),
            ])
            ->actions([])
            ->bulkActions([]);
    }
}
