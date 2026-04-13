<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Data User';
    protected static ?string $navigationGroup = 'Manajemen';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_lengkap')->label('Nama Lengkap')->required(),
            Forms\Components\TextInput::make('username')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('password')->password()->revealable()
                ->required(fn($operation) => $operation === 'create')
                ->dehydrateStateUsing(fn($state) => filled($state) ? bcrypt($state) : null)
                ->dehydrated(fn($state) => filled($state)),
            Forms\Components\Select::make('role')
                ->options(collect(UserRole::cases())->mapWithKeys(fn($r) => [$r->value => $r->label()]))
                ->required(),
            Forms\Components\TextInput::make('telepon'),
            Forms\Components\Textarea::make('alamat')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')->label('Nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('username')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\BadgeColumn::make('role')
                    ->formatStateUsing(fn($state) => $state instanceof UserRole ? $state->label() : $state)
                    ->colors(['primary' => 'admin', 'success' => 'siswa']),
                Tables\Columns\TextColumn::make('telepon'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record, Tables\Actions\DeleteAction $action) {
                        if ($record->siswa?->peminjamans()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa dihapus')
                                ->body('User ini memiliki data peminjaman aktif.')
                                ->danger()->send();
                            $action->cancel();
                            return;
                        }
                        if ($record->siswa()->exists()) {
                            \Filament\Notifications\Notification::make()
                                ->title('Tidak bisa dihapus')
                                ->body('Hapus data siswa terlebih dahulu sebelum menghapus user ini.')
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
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
