<?php

namespace App\Filament\Resources;

use App\Enums\StatusSiswa;
use App\Enums\UserRole;
use App\Filament\Resources\SiswaResource\Pages;
use App\Models\Siswa;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Data Siswa';
    protected static ?string $navigationGroup = 'Perpustakaan';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Akun User')->schema([
                Forms\Components\Select::make('user_id')
                    ->label('User')
                    ->options(fn() => User::where('role', UserRole::Siswa)
                        ->whereDoesntHave('siswa')
                        ->pluck('nama_lengkap', 'id'))
                    ->searchable()->required(),
            ]),
            Forms\Components\Section::make('Data Siswa')->schema([
                Forms\Components\TextInput::make('nis')->label('NIS')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('kelas')->required(),
                Forms\Components\TextInput::make('jurusan'),
                Forms\Components\DatePicker::make('tanggal_lahir')->label('Tanggal Lahir'),
                Forms\Components\Select::make('status')
                    ->options(collect(StatusSiswa::cases())->mapWithKeys(fn($s) => [$s->value => $s->label()]))
                    ->default('aktif')->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateIcon('heroicon-o-academic-cap')
            ->emptyStateHeading('Belum ada data siswa')
            ->emptyStateDescription('Tambah siswa baru dengan klik tombol di atas.')
            ->columns([
                Tables\Columns\TextColumn::make('user.nama_lengkap')->label('Nama Lengkap')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nis')->label('NIS')->searchable()->copyable()->copyMessage('NIS disalin'),
                Tables\Columns\TextColumn::make('kelas')->searchable(),
                Tables\Columns\TextColumn::make('jurusan')->placeholder('—'),
                Tables\Columns\TextColumn::make('tanggal_lahir')->label('Tgl Lahir')->date('d/m/Y')->placeholder('—'),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => $state instanceof StatusSiswa ? $state->label() : $state)
                    ->colors(['success' => 'aktif', 'info' => 'lulus', 'danger' => 'keluar']),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(StatusSiswa::cases())->mapWithKeys(fn($s) => [$s->value => $s->label()])),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record, Tables\Actions\DeleteAction $action) {
                        if ($record->peminjamans()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa dihapus')
                                ->body('Siswa ini masih memiliki data peminjaman.')
                                ->danger()->send();
                            $action->cancel();
                        }
                    }),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSiswas::route('/'),
            'create' => Pages\CreateSiswa::route('/create'),
            'edit'   => Pages\EditSiswa::route('/{record}/edit'),
        ];
    }
}
