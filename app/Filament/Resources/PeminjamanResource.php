<?php

namespace App\Filament\Resources;

use App\Enums\StatusPeminjaman;
use App\Filament\Resources\PeminjamanResource\Pages;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-right-circle';
    protected static ?string $navigationLabel = 'Peminjaman';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Peminjaman')->schema([
                Forms\Components\TextInput::make('kode_peminjaman')
                    ->label('Kode Peminjaman')
                    ->default(fn() => Peminjaman::generateKode())
                    ->disabled()->dehydrated()->required(),
                Forms\Components\Select::make('siswa_id')
                    ->label('Siswa')
                    ->options(fn() => Siswa::with('user')->where('status', 'aktif')->get()
                        ->mapWithKeys(fn($s) => [$s->id => "{$s->nis} - {$s->user->nama_lengkap}"]))
                    ->searchable()->required(),
                Forms\Components\Select::make('buku_id')
                    ->label('Buku')
                    ->options(fn() => Buku::where('stok', '>', 0)->get()
                        ->mapWithKeys(fn($b) => [$b->id => "{$b->kode_buku} - {$b->judul}"]))
                    ->searchable()->required(),
                Forms\Components\Hidden::make('admin_id')->default(fn() => auth()->id()),
                Forms\Components\DatePicker::make('tanggal_pinjam')->label('Tanggal Pinjam')->default(now())->required(),
                Forms\Components\DatePicker::make('batas_pengembalian')->label('Batas Pengembalian')
                    ->default(fn() => now()->addDays((int)\App\Models\Pengaturan::nilai('maks_hari_pinjam', 7)))->required(),
                Forms\Components\Select::make('status')
                    ->options(collect(StatusPeminjaman::cases())->mapWithKeys(fn($s) => [$s->value => $s->label()]))
                    ->default('dipinjam')->required(),
                Forms\Components\Textarea::make('catatan')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateIcon('heroicon-o-arrow-right-circle')
            ->emptyStateHeading('Belum ada peminjaman')
            ->emptyStateDescription('Buat peminjaman baru atau tunggu pengajuan dari siswa.')
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('kode_peminjaman')->label('Kode')->searchable()->sortable()->copyable()->copyMessage('Kode disalin'),
                Tables\Columns\TextColumn::make('siswa.user.nama_lengkap')->label('Nama Siswa')->searchable(),
                Tables\Columns\TextColumn::make('buku.judul')->label('Judul Buku')->limit(30)->tooltip(fn($record) => $record->buku?->judul),
                Tables\Columns\TextColumn::make('tanggal_pinjam')->label('Tgl Pinjam')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('batas_pengembalian')->label('Batas Kembali')->date('d/m/Y')
                    ->color(fn($record) => $record->status?->value === 'dipinjam' && $record->batas_pengembalian?->isPast() ? 'danger' : null),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => $state instanceof StatusPeminjaman ? $state->label() : $state)
                    ->colors(['gray' => 'menunggu', 'info' => 'dipinjam', 'success' => 'dikembalikan', 'danger' => 'terlambat', 'warning' => 'hilang']),
                Tables\Columns\TextColumn::make('denda')->money('IDR')->placeholder('Rp 0'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(StatusPeminjaman::cases())->mapWithKeys(fn($s) => [$s->value => $s->label()])),
            ])
            ->actions([
                Tables\Actions\Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status === \App\Enums\StatusPeminjaman::Menunggu)
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Peminjaman')
                    ->modalDescription(fn($record) => "Setujui peminjaman buku \"{$record->buku?->judul}\" oleh {$record->siswa?->user?->nama_lengkap}?")
                    ->modalSubmitActionLabel('Ya, Setujui')
                    ->action(function ($record) {
                        $record->update([
                            'status'   => \App\Enums\StatusPeminjaman::Dipinjam,
                            'admin_id' => auth()->id(),
                        ]);
                        $record->buku->decrement('stok');
                        \Filament\Notifications\Notification::make()
                            ->title('Peminjaman Disetujui')
                            ->body("Buku \"{$record->buku?->judul}\" berhasil dipinjamkan.")
                            ->success()->send();
                    }),
                Tables\Actions\Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn($record) => $record->status === \App\Enums\StatusPeminjaman::Menunggu)
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Peminjaman')
                    ->modalDescription(fn($record) => "Tolak permintaan peminjaman buku \"{$record->buku?->judul}\" oleh {$record->siswa?->user?->nama_lengkap}?")
                    ->modalSubmitActionLabel('Ya, Tolak')
                    ->action(function ($record) {
                        $record->update([
                            'status'   => \App\Enums\StatusPeminjaman::Ditolak,
                            'admin_id' => auth()->id(),
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('Peminjaman Ditolak')
                            ->body("Permintaan peminjaman \"{$record->buku?->judul}\" telah ditolak.")
                            ->warning()->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record, Tables\Actions\DeleteAction $action) {
                        if ($record->pengembalian()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa dihapus')
                                ->body('Peminjaman ini sudah memiliki data pengembalian.')
                                ->danger()->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make()
                    ->before(function ($records, Tables\Actions\DeleteBulkAction $action) {
                        foreach ($records as $record) {
                            if ($record->pengembalian()->exists()) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Tidak bisa dihapus')
                                    ->body("Peminjaman {$record->kode_peminjaman} masih punya data pengembalian.")
                                    ->danger()->send();
                                $action->cancel();
                                return;
                            }
                        }
                    }),
            ])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPeminjamans::route('/'),
            'create' => Pages\CreatePeminjaman::route('/create'),
            'edit'   => Pages\EditPeminjaman::route('/{record}/edit'),
        ];
    }
}
