<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BukuResource\Pages;
use App\Models\Buku;
use App\Models\Kategori;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class BukuResource extends Resource
{
    protected static ?string $model = Buku::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Data Buku';
    protected static ?string $navigationGroup = 'Perpustakaan';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas Buku')->schema([
                Forms\Components\TextInput::make('kode_buku')
                    ->label('Kode Buku')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('judul')->required(),
                Forms\Components\TextInput::make('penulis')->required(),
                Forms\Components\TextInput::make('penerbit')->required(),
                Forms\Components\TextInput::make('tahun_terbit')->label('Tahun Terbit')->numeric(),
                Forms\Components\Select::make('kategori')
                    ->options(fn() => Kategori::pluck('nama_kategori', 'nama_kategori'))
                    ->searchable()->required(),
                Forms\Components\TextInput::make('isbn')->label('ISBN'),
                Forms\Components\TextInput::make('jumlah_halaman')->label('Jumlah Halaman')->numeric(),
            ])->columns(2),
            Forms\Components\Section::make('Stok & Lainnya')->schema([
                Forms\Components\TextInput::make('stok')->numeric()->default(0)->required(),
                Forms\Components\TextInput::make('lokasi_rak')->label('Lokasi Rak'),
                Forms\Components\Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateIcon('heroicon-o-book-open')
            ->emptyStateHeading('Belum ada buku')
            ->emptyStateDescription('Tambah koleksi buku perpustakaan dengan klik tombol di atas.')
            ->defaultSort('judul')
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->label('Cover')->disk('public')->square()
                    ->defaultImageUrl('https://placehold.co/60x60?text=No+Cover'),
                Tables\Columns\TextColumn::make('kode_buku')->label('Kode')->searchable()->sortable()->copyable(),
                Tables\Columns\TextColumn::make('judul')->searchable()->limit(35)->tooltip(fn($record) => $record->judul),
                Tables\Columns\TextColumn::make('penulis')->searchable()->placeholder('—'),
                Tables\Columns\TextColumn::make('kategori')->badge(),
                Tables\Columns\TextColumn::make('stok')->sortable()
                    ->color(fn($state) => $state > 0 ? 'success' : 'danger')
                    ->formatStateUsing(fn($state) => $state > 0 ? $state : 'Habis'),
                Tables\Columns\TextColumn::make('lokasi_rak')->label('Rak')->placeholder('—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->options(fn() => Kategori::pluck('nama_kategori', 'nama_kategori')),
            ])
            ->actions([
                Tables\Actions\Action::make('upload_cover')
                    ->label('Cover')
                    ->icon('heroicon-o-photo')
                    ->color('info')
                    ->form([
                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Upload Cover Baru')
                            ->image()
                            ->disk('public')
                            ->directory('covers')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->required(),
                    ])
                    ->action(function (Buku $record, array $data) {
                        // Hapus cover lama kalau ada
                        if ($record->cover_image) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($record->cover_image);
                        }
                        $record->update(['cover_image' => $data['cover_image']]);
                        \Filament\Notifications\Notification::make()
                            ->title('Cover berhasil diupdate')->success()->send();
                    }),
                Tables\Actions\Action::make('hapus_cover')
                    ->label('Hapus Cover')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->visible(fn(Buku $record) => $record->cover_image !== null)
                    ->requiresConfirmation()
                    ->action(function (Buku $record) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($record->cover_image);
                        $record->update(['cover_image' => null]);
                        \Filament\Notifications\Notification::make()
                            ->title('Cover dihapus')->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (Buku $record, Tables\Actions\DeleteAction $action) {
                        if ($record->peminjamans()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa dihapus')
                                ->body('Buku ini masih memiliki data peminjaman.')
                                ->danger()->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make()
                    ->before(function ($records, Tables\Actions\DeleteBulkAction $action) {
                        foreach ($records as $record) {
                            if ($record->peminjamans()->exists()) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Tidak bisa dihapus')
                                    ->body("Buku \"{$record->judul}\" masih punya data peminjaman.")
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
            'index'  => Pages\ListBukus::route('/'),
            'create' => Pages\CreateBuku::route('/create'),
            'edit'   => Pages\EditBuku::route('/{record}/edit'),
        ];
    }
}
