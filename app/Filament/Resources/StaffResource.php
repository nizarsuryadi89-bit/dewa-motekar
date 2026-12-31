<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\StaffResource\Pages;
use App\Models\Staff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StaffResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Staff::class;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('category', 'sanggar');
    }

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Operasional Sanggar';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Data Nonoman';

    protected static ?string $modelLabel = 'Nonoman';

    protected static ?string $pluralModelLabel = 'Data Nonoman';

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
                            Forms\Components\Section::make('Informasi Nonoman')
                                ->description('Data identitas, kontak, kelas, dan minat divisi nonoman.')
                                ->icon('heroicon-o-identification')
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
                                    Forms\Components\Select::make('division_id')
                                        ->label('Divisi Pilihan')
                                        ->relationship('division', 'name')
                                        ->searchable()
                                        ->preload(),
                                    Forms\Components\Select::make('class_name')
                                        ->label('Kategori / Kelas')
                                        ->options(AttendanceResource::NONOMAN_CATEGORIES)
                                        ->searchable(),
                                    Forms\Components\TextInput::make('angkatan')
                                        ->label('Angkatan')
                                        ->placeholder('Contoh: 2026 / Angkatan V')
                                        ->maxLength(100),
                                    Forms\Components\Grid::make([
                                        'default' => 1,
                                        'md' => 3,
                                    ])
                                        ->columnSpanFull()
                                        ->schema([
                                            Forms\Components\TextInput::make('school')
                                                ->label('Sekolah / Instansi')
                                                ->maxLength(255),
                                            Forms\Components\TextInput::make('birth_place')
                                                ->label('Tempat Lahir')
                                                ->maxLength(255),
                                            Forms\Components\DatePicker::make('birth_date')
                                                ->label('Tanggal Lahir')
                                                ->displayFormat('d F Y')
                                                ->native(false),
                                        ]),
                                    Forms\Components\Textarea::make('address')
                                        ->label('Alamat Lengkap')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    Forms\Components\Textarea::make('reason')
                                        ->label('Alasan Bergabung / Catatan')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),

                            Forms\Components\Section::make('Label Publik')
                                ->description('Label yang ditampilkan pada kartu nonoman di halaman publik.')
                                ->icon('heroicon-o-tag')
                                ->columns(2)
                                ->schema([
                                    Forms\Components\TextInput::make('position')
                                        ->label('Keterangan / Kelas (ID)')
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('position_en')
                                        ->label('Keterangan / Kelas (EN)')
                                        ->maxLength(255),
                                    Forms\Components\Hidden::make('category')
                                        ->default('sanggar'),
                                ]),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Foto Profil')
                                ->description('Unggah foto terbaik dengan rasio persegi.')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('photo')
                                        ->label('Foto')
                                        ->image()
                                        ->disk('public')
                                        ->directory('staff')
                                        ->imagePreviewHeight('220')
                                        ->openable()
                                        ->downloadable()
                                        ->maxSize(5120),
                                ]),
                            Forms\Components\Section::make('Berkas Pembayaran')
                                ->description('Opsional: bukti transfer pendaftaran.')
                                ->icon('heroicon-o-document-check')
                                ->schema([
                                    Forms\Components\FileUpload::make('payment_proof')
                                        ->label('Bukti Transfer / Bayar')
                                        ->image()
                                        ->disk('public')
                                        ->directory('payment_proofs')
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
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Kelas')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('school')
                    ->label('Sekolah')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('WhatsApp')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('division.name')
                    ->label('Divisi')
                    ->placeholder('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('class_name')
                    ->label('Kelas')
                    ->options(fn (): array => Staff::query()
                        ->where('category', 'sanggar')
                        ->whereNotNull('class_name')
                        ->where('class_name', '!=', '')
                        ->distinct()
                        ->orderBy('class_name')
                        ->pluck('class_name', 'class_name')
                        ->all()),
                Tables\Filters\SelectFilter::make('division_id')
                    ->label('Divisi')
                    ->relationship('division', 'name'),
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
            'index' => Pages\ListStaff::route('/'),
            'create' => Pages\CreateStaff::route('/create'),
            'edit' => Pages\EditStaff::route('/{record}/edit'),
        ];
    }
}
