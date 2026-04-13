<?php

namespace App\Filament\Siswa\Resources;

use App\Filament\Siswa\Resources\BukuResource\Pages;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BukuResource extends Resource
{
    protected static ?string $model = Buku::class;
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Koleksi Buku';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Buku::query()->where('stok', '>', 0))
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->label('Cover')->disk('public')->square(),
                Tables\Columns\TextColumn::make('kode_buku')->label('Kode')->searchable(),
                Tables\Columns\TextColumn::make('judul')->searchable()->sortable()->limit(40),
                Tables\Columns\TextColumn::make('penulis')->searchable(),
                Tables\Columns\TextColumn::make('kategori')->badge(),
                Tables\Columns\TextColumn::make('tahun_terbit')->label('Tahun'),
                Tables\Columns\TextColumn::make('lokasi_rak')->label('Rak'),
                Tables\Columns\TextColumn::make('stok')->label('Stok')->color('success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->options(fn() => Kategori::pluck('nama_kategori', 'nama_kategori')),
            ])
            ->actions([
                Tables\Actions\Action::make('pinjam')
                    ->label('Pinjam')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('primary')
                    // Cek apakah siswa sudah punya permintaan pending untuk buku ini
                    ->hidden(function (Buku $record) {
                        $siswa = auth()->user()->siswa;
                        if (!$siswa) return true;
                        return Peminjaman::where('siswa_id', $siswa->id)
                            ->where('buku_id', $record->id)
                            ->whereIn('status', ['menunggu', 'dipinjam'])
                            ->exists();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Ajukan Peminjaman')
                    ->modalDescription(fn(Buku $record) => "Kamu akan mengajukan peminjaman buku \"{$record->judul}\". Permintaan akan menunggu persetujuan admin.")
                    ->modalSubmitActionLabel('Ya, Ajukan')
                    ->action(function (Buku $record) {
                        $siswa = auth()->user()->siswa;
                        if (!$siswa) {
                            Notification::make()->title('Error')->body('Data siswa tidak ditemukan.')->danger()->send();
                            return;
                        }

                        Peminjaman::create([
                            'kode_peminjaman'   => Peminjaman::generateKode(),
                            'siswa_id'          => $siswa->id,
                            'buku_id'           => $record->id,
                            'admin_id'          => 1, // akan diupdate saat admin setujui
                            'tanggal_pinjam'    => now(),
                            'batas_pengembalian'=> now()->addDays(7),
                            'status'            => 'menunggu',
                        ]);

                        Notification::make()
                            ->title('Permintaan Terkirim')
                            ->body('Permintaan peminjaman kamu sedang menunggu persetujuan admin.')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBukus::route('/'),
        ];
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }
}
