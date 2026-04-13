<?php

namespace App\Filament\Siswa\Resources;

use App\Enums\StatusPeminjaman;
use App\Filament\Siswa\Resources\PeminjamanResource\Pages;
use App\Models\Peminjaman;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Riwayat Peminjaman';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $siswa = auth()->user()->siswa;
                if (!$siswa) return Peminjaman::query()->whereRaw('0=1');
                return Peminjaman::query()->where('siswa_id', $siswa->id)->latest('tanggal_pinjam');
            })
            ->columns([
                Tables\Columns\TextColumn::make('kode_peminjaman')->label('Kode')->searchable(),
                Tables\Columns\TextColumn::make('buku.judul')->label('Judul Buku')->limit(35),
                Tables\Columns\TextColumn::make('tanggal_pinjam')->label('Tgl Pinjam')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('batas_pengembalian')->label('Batas Kembali')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('tanggal_kembali')->label('Tgl Kembali')->date('d/m/Y'),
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
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPeminjamans::route('/'),
        ];
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }
}
