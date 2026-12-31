<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeeResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Employee::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Operasional Sanggar';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Karyawan & Pelatih';

    protected static ?string $modelLabel = 'Karyawan / Pelatih';

    protected static ?string $pluralModelLabel = 'Karyawan & Pelatih';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Informasi Karyawan & Pelatih')
                                ->description('Data identitas, kontak, jabatan, dan penugasan tim operasional.')
                                ->icon('heroicon-o-briefcase')
                                ->columns(2)
                                ->schema([
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->prefixIcon('heroicon-m-user')
                                        ->required()
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('email')
                                        ->label('Email')
                                        ->prefixIcon('heroicon-m-envelope')
                                        ->email()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('phone')
                                        ->label('Nomor WhatsApp')
                                        ->prefixIcon('heroicon-m-phone')
                                        ->tel()
                                        ->maxLength(30),
                                    Forms\Components\TextInput::make('position')
                                        ->label('Jabatan / Posisi (ID)')
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('position_en')
                                        ->label('Jabatan / Posisi (EN)')
                                        ->maxLength(255),
                                    Forms\Components\Select::make('division_id')
                                        ->label('Divisi (Khusus Pelatih)')
                                        ->relationship('division', 'name')
                                        ->searchable()
                                        ->preload(),
                                    Forms\Components\Select::make('user_id')
                                        ->label('Akun Login Terkait (Opsional)')
                                        ->relationship('user', 'name')
                                        ->searchable()
                                        ->preload(),
                                    Forms\Components\DatePicker::make('joined_at')
                                        ->label('Tanggal Bergabung')
                                        ->displayFormat('d F Y')
                                        ->native(false)
                                        ->columnSpanFull(),
                                    Forms\Components\Textarea::make('address')
                                        ->label('Alamat Lengkap')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Peran & Status')
                                ->icon('heroicon-o-shield-check')
                                ->schema([
                                    Forms\Components\ToggleButtons::make('role_type')
                                        ->label('Kategori')
                                        ->options([
                                            'pelatih' => 'Pelatih',
                                            'karyawan' => 'Karyawan',
                                            'manajemen' => 'Manajemen',
                                        ])
                                        ->icons([
                                            'pelatih' => 'heroicon-m-academic-cap',
                                            'karyawan' => 'heroicon-m-user-group',
                                            'manajemen' => 'heroicon-m-briefcase',
                                        ])
                                        ->colors([
                                            'pelatih' => 'primary',
                                            'karyawan' => 'warning',
                                            'manajemen' => 'success',
                                        ])
                                        ->inline()
                                        ->required()
                                        ->default('karyawan'),
                                    Forms\Components\Toggle::make('is_active')
                                        ->label('Status Aktif')
                                        ->helperText('Aktifkan untuk mengikutsertakan dalam absensi karyawan & pelatih.')
                                        ->default(true),
                                ]),
                            Forms\Components\Section::make('Foto Profil')
                                ->description('Unggah foto terbaik dengan rasio persegi.')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('photo')
                                        ->label('Foto')
                                        ->image()
                                        ->disk('public')
                                        ->directory('employees')
                                        ->imagePreviewHeight('220')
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
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('role_type')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pelatih' => 'primary',
                        'manajemen' => 'success',
                        'karyawan' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('division.name')
                    ->label('Divisi')
                    ->placeholder('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('WhatsApp')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role_type')
                    ->label('Kategori')
                    ->options([
                        'pelatih' => 'Pelatih',
                        'karyawan' => 'Karyawan',
                        'manajemen' => 'Manajemen',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }
}
