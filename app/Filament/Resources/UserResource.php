<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = User::class;

    public static function canDelete(Model $record): bool
    {
        return static::currentUserIsAdmin() && auth()->id() !== $record->getKey();
    }

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Komunikasi & Sistem';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Akun Pengguna';

    protected static ?string $modelLabel = 'Akun Pengguna';

    protected static ?string $pluralModelLabel = 'Akun Pengguna';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Informasi Akun')
                        ->description('Kredensial masuk dan profil pengalaman pengelola atau pelatih.')
                        ->icon('heroicon-o-user')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Lengkap')
                                ->prefixIcon('heroicon-m-user')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('email')
                                ->label('Alamat Email')
                                ->prefixIcon('heroicon-m-envelope')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),
                            Forms\Components\TextInput::make('password')
                                ->label('Kata Sandi')
                                ->helperText('Kosongkan jika tidak ingin mengubah kata sandi.')
                                ->password()
                                ->revealable()
                                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                                ->dehydrated(fn ($state) => filled($state))
                                ->required(fn (string $context): bool => $context === 'create')
                                ->maxLength(255)
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('portfolio')
                                ->label('Portofolio & Pengalaman')
                                ->columnSpanFull()
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'bulletList',
                                    'orderedList',
                                    'redo',
                                    'undo',
                                ]),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Hak Akses')
                                ->icon('heroicon-o-shield-check')
                                ->schema([
                                    Forms\Components\ToggleButtons::make('role')
                                        ->label('Peran Pengguna')
                                        ->options([
                                            'admin' => 'Admin',
                                            'pelatih' => 'Pelatih',
                                        ])
                                        ->icons([
                                            'admin' => 'heroicon-m-shield-check',
                                            'pelatih' => 'heroicon-m-academic-cap',
                                        ])
                                        ->colors([
                                            'admin' => 'success',
                                            'pelatih' => 'warning',
                                        ])
                                        ->inline()
                                        ->default('admin')
                                        ->required(),
                                    Forms\Components\Select::make('employee_id')
                                        ->label('Hubungkan ke Karyawan / Pelatih')
                                        ->placeholder('Pilih data karyawan atau pelatih...')
                                        ->options(fn (?User $record): array => \App\Models\Employee::query()
                                            ->where(function ($query) use ($record): void {
                                                $query->whereNull('user_id');
                                                if ($record !== null) {
                                                    $query->orWhere('user_id', $record->id);
                                                }
                                            })
                                            ->orderBy('name')
                                            ->pluck('name', 'id')
                                            ->all())
                                        ->searchable()
                                        ->live()
                                        ->afterStateHydrated(fn (Forms\Set $set, ?User $record) => $set('employee_id', $record?->employee?->id))
                                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get): void {
                                            if (! $state) {
                                                return;
                                            }
                                            $employee = \App\Models\Employee::find($state);
                                            if ($employee === null) {
                                                return;
                                            }
                                            if (blank($get('name'))) {
                                                $set('name', $employee->name);
                                            }
                                            if (blank($get('email')) && filled($employee->email)) {
                                                $set('email', $employee->email);
                                            }
                                        })
                                        ->dehydrated(false),
                                ]),
                            Forms\Components\Section::make('Foto Profil')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('photo')
                                        ->label('Foto Profil')
                                        ->image()
                                        ->disk('public')
                                        ->directory('users/photos')
                                        ->imagePreviewHeight('200')
                                        ->openable()
                                        ->downloadable()
                                        ->maxSize(5120),
                                ]),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Karyawan / Pelatih')
                    ->badge()
                    ->color('info')
                    ->placeholder('Belum terhubung')
                    ->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'success',
                        'pelatih' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar Pada')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Peran')
                    ->options([
                        'admin' => 'Admin',
                        'pelatih' => 'Pelatih',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
