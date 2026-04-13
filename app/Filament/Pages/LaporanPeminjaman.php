<?php

namespace App\Filament\Pages;

use App\Enums\StatusPeminjaman;
use App\Models\Peminjaman;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LaporanPeminjaman extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon  = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort     = 1;
    protected static string $view             = 'filament.pages.laporan-peminjaman';

    public function table(Table $table): Table
    {
        return $table
            ->query(Peminjaman::query()->with(['siswa.user', 'buku']))
            ->columns([
                Tables\Columns\TextColumn::make('kode_peminjaman')->label('Kode')
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('siswa.user.nama_lengkap')->label('Siswa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('buku.judul')->label('Buku')->limit(30),
                Tables\Columns\TextColumn::make('tanggal_pinjam')->label('Tgl Pinjam')
                    ->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('batas_pengembalian')->label('Batas Kembali')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('tanggal_kembali')->label('Tgl Kembali')
                    ->date('d/m/Y'),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => $state instanceof StatusPeminjaman ? $state->label() : $state)
                    ->colors([
                        'gray'    => 'menunggu',
                        'info'    => 'dipinjam',
                        'success' => 'dikembalikan',
                        'danger'  => 'terlambat',
                        'warning' => 'hilang',
                        'danger'  => 'ditolak',
                    ]),
                Tables\Columns\TextColumn::make('denda')->money('IDR'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(StatusPeminjaman::cases())
                        ->mapWithKeys(fn($s) => [$s->value => $s->label()])),
                Tables\Filters\Filter::make('terlambat')
                    ->label('Hanya Terlambat')
                    ->query(fn(Builder $q) => $q->where('status', 'terlambat')),
            ])
            ->defaultSort('tanggal_pinjam', 'desc');
    }
}
