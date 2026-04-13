<?php

namespace App\Filament\Resources;

use App\Enums\KondisiBuku;
use App\Filament\Resources\PengembalianResource\Pages;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PengembalianResource extends Resource
{
    protected static ?string $model = Pengembalian::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-left-circle';
    protected static ?string $navigationLabel = 'Pengembalian';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 2;

    private static function getDendaPerHari(): int
    {
        return (int) \App\Models\Pengaturan::nilai('denda_per_hari', 1000);
    }

    private static function hitungDenda(int $keterlambatan, string $kondisi): int
    {
        $dendaKeterlambatan = 0;
        if ($keterlambatan > 0) {
            $flat    = (int) \App\Models\Pengaturan::nilai('denda_flat', 5000);
            $perHari = (int) \App\Models\Pengaturan::nilai('denda_per_hari', 1000);
            $dendaKeterlambatan = $flat + ($keterlambatan * $perHari);
        }

        $dendaKondisi = match($kondisi) {
            'rusak'  => (int) \App\Models\Pengaturan::nilai('denda_rusak', 10000),
            'hilang' => (int) \App\Models\Pengaturan::nilai('denda_hilang', 50000),
            default  => 0,
        };

        return $dendaKeterlambatan + $dendaKondisi;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Pengembalian')->schema([
                Forms\Components\Select::make('peminjaman_id')
                    ->label('Kode Peminjaman')
                    ->options(fn() => Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])
                        ->with(['siswa.user', 'buku'])->get()
                        ->mapWithKeys(fn($p) => [
                            $p->id => "{$p->kode_peminjaman} - {$p->siswa->user->nama_lengkap} ({$p->buku->judul})"
                        ]))
                    ->searchable()->required()->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        if (!$state) return;
                        $p = Peminjaman::find($state);
                        if (!$p) return;
                        $tgl = $get('tanggal_kembali_aktual') ?? now()->toDateString();
                        $telat = Carbon::parse($tgl)->gt($p->batas_pengembalian)
                            ? Carbon::parse($p->batas_pengembalian)->diffInDays($tgl) : 0;
                        $set('keterlambatan', $telat);
                        $set('denda_dibayar', self::hitungDenda($telat, $get('kondisi_buku') ?? 'baik'));
                    }),
                Forms\Components\Hidden::make('admin_id')->default(fn() => auth()->id()),
                Forms\Components\DatePicker::make('tanggal_kembali_aktual')
                    ->label('Tanggal Kembali')->default(now())->required()->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        $p = Peminjaman::find($get('peminjaman_id'));
                        if (!$p || !$state) return;
                        $telat = Carbon::parse($state)->gt($p->batas_pengembalian)
                            ? Carbon::parse($p->batas_pengembalian)->diffInDays($state) : 0;
                        $set('keterlambatan', $telat);
                        $set('denda_dibayar', self::hitungDenda($telat, $get('kondisi_buku') ?? 'baik'));
                    }),
                Forms\Components\TextInput::make('keterlambatan')
                    ->label('Keterlambatan (hari)')->numeric()->default(0)->disabled()->dehydrated(),
                Forms\Components\TextInput::make('denda_dibayar')
                    ->label('Denda (Rp)')->numeric()->default(0)->prefix('Rp'),
                Forms\Components\Select::make('kondisi_buku')
                    ->label('Kondisi Buku')
                    ->options(collect(KondisiBuku::cases())->mapWithKeys(fn($k) => [$k->value => $k->label()]))
                    ->default('baik')->required()->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                        $telat = (int) ($get('keterlambatan') ?? 0);
                        $set('denda_dibayar', self::hitungDenda($telat, $state ?? 'baik'));
                    }),
                Forms\Components\Textarea::make('catatan')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateIcon('heroicon-o-arrow-left-circle')
            ->emptyStateHeading('Belum ada pengembalian')
            ->emptyStateDescription('Data pengembalian akan muncul setelah siswa mengembalikan buku.')
            ->defaultSort('tanggal_kembali_aktual', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('peminjaman.kode_peminjaman')->label('Kode Pinjam')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('peminjaman.siswa.user.nama_lengkap')->label('Nama Siswa'),
                Tables\Columns\TextColumn::make('peminjaman.buku.judul')->label('Judul Buku')->limit(30),
                Tables\Columns\TextColumn::make('tanggal_kembali_aktual')->label('Tgl Kembali')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('keterlambatan')->label('Terlambat (hari)')
                    ->color(fn($state) => $state > 0 ? 'danger' : 'success')
                    ->formatStateUsing(fn($state) => $state > 0 ? "{$state} hari" : 'Tepat waktu'),
                Tables\Columns\TextColumn::make('denda_dibayar')->label('Denda')->money('IDR')->placeholder('Rp 0'),
                Tables\Columns\BadgeColumn::make('kondisi_buku')
                    ->formatStateUsing(fn($state) => $state instanceof KondisiBuku ? $state->label() : $state)
                    ->colors(['success' => 'baik', 'warning' => 'rusak', 'danger' => 'hilang']),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\ViewAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPengembalians::route('/'),
            'create' => Pages\CreatePengembalian::route('/create'),
            'edit'   => Pages\EditPengembalian::route('/{record}/edit'),
        ];
    }
}
