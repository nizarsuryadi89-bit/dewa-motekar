<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MemberRegistrationResource\Pages;
use App\Models\MemberRegistration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class MemberRegistrationResource extends Resource
{
    protected static ?string $model = MemberRegistration::class;

    public static function canViewAny(): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || (auth()->user()?->isPelatih() ?? false);
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationGroup = 'Operasional Sanggar';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pendaftar';

    protected static ?string $modelLabel = 'Pendaftar';

    protected static ?string $pluralModelLabel = 'Pendaftar Anggota';

    public static function getNavigationBadge(): ?string
    {
        $pending = static::getModel()::where('status', 'Menunggu')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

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
                            Forms\Components\Section::make('Informasi Pendaftar')
                                ->description('Data identitas dan minat divisi yang dikirim melalui formulir pendaftaran.')
                                ->icon('heroicon-o-user')
                                ->columns(2)
                                ->schema([
                                    Forms\Components\TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->prefixIcon('heroicon-m-user')
                                        ->disabled(),
                                    Forms\Components\TextInput::make('email')
                                        ->label('Email')
                                        ->prefixIcon('heroicon-m-envelope')
                                        ->placeholder('-')
                                        ->email()
                                        ->disabled(),
                                    Forms\Components\TextInput::make('phone')
                                        ->label('Nomor WhatsApp')
                                        ->prefixIcon('heroicon-m-phone')
                                        ->tel()
                                        ->disabled(),
                                    Forms\Components\Select::make('division_id')
                                        ->label('Divisi Pilihan')
                                        ->relationship('division', 'name')
                                        ->disabled(),
                                    Forms\Components\Grid::make([
                                        'default' => 1,
                                        'md' => 3,
                                    ])
                                        ->columnSpanFull()
                                        ->schema([
                                            Forms\Components\TextInput::make('class_name')
                                                ->label('Kelas')
                                                ->placeholder('-')
                                                ->disabled(),
                                            Forms\Components\TextInput::make('birth_place')
                                                ->label('Tempat Lahir')
                                                ->placeholder('-')
                                                ->disabled(),
                                            Forms\Components\DatePicker::make('birth_date')
                                                ->label('Tanggal Lahir')
                                                ->displayFormat('d F Y')
                                                ->native(false)
                                                ->placeholder('-')
                                                ->disabled(),
                                        ]),
                                    Forms\Components\Textarea::make('address')
                                        ->label('Alamat Lengkap')
                                        ->rows(3)
                                        ->placeholder('-')
                                        ->disabled()
                                        ->columnSpanFull(),
                                    Forms\Components\Textarea::make('reason')
                                        ->label('Alasan Bergabung')
                                        ->rows(3)
                                        ->placeholder('-')
                                        ->disabled()
                                        ->columnSpanFull(),
                                ]),
                            Forms\Components\Section::make('Dokumen & Berkas')
                                ->description('Foto pendaftar dan bukti transfer pendaftaran.')
                                ->icon('heroicon-o-photo')
                                ->columns(2)
                                ->schema([
                                    Forms\Components\FileUpload::make('photo')
                                        ->label('Foto Pendaftar')
                                        ->image()
                                        ->directory('members')
                                        ->imagePreviewHeight('220')
                                        ->openable()
                                        ->downloadable()
                                        ->maxSize(5120),
                                    Forms\Components\FileUpload::make('payment_proof')
                                        ->label('Bukti Transfer / Bayar')
                                        ->image()
                                        ->directory('payment_proofs')
                                        ->imagePreviewHeight('220')
                                        ->openable()
                                        ->downloadable()
                                        ->maxSize(5120),
                                ]),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Verifikasi Status')
                                ->description('Pilih keputusan hasil peninjauan pendaftar.')
                                ->icon('heroicon-o-shield-check')
                                ->schema([
                                    Forms\Components\ToggleButtons::make('status')
                                        ->label('Status Pendaftaran')
                                        ->options([
                                            'Menunggu' => 'Menunggu',
                                            'Diterima' => 'Diterima',
                                            'Ditolak' => 'Ditolak',
                                        ])
                                        ->icons([
                                            'Menunggu' => 'heroicon-m-clock',
                                            'Diterima' => 'heroicon-m-check-circle',
                                            'Ditolak' => 'heroicon-m-x-circle',
                                        ])
                                        ->colors([
                                            'Menunggu' => 'warning',
                                            'Diterima' => 'success',
                                            'Ditolak' => 'danger',
                                        ])
                                        ->required(),
                                ]),
                            Forms\Components\Section::make('Ringkasan Pendaftaran')
                                ->icon('heroicon-o-information-circle')
                                ->schema([
                                    Forms\Components\Placeholder::make('created_at_info')
                                        ->label('Tanggal Mendaftar')
                                        ->content(fn (?MemberRegistration $record): string => $record?->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-'),
                                    Forms\Components\Placeholder::make('updated_at_info')
                                        ->label('Terakhir Diperbarui')
                                        ->content(fn (?MemberRegistration $record): string => $record?->updated_at?->locale('id')->diffForHumans() ?? '-'),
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
                    ->circular()
                    ->action(
                        Tables\Actions\Action::make('view_photo')
                            ->modalHeading('Foto Pendaftar')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->disabled(fn ($record): bool => blank($record->photo))
                            ->modalContent(fn ($record): HtmlString => new HtmlString(
                                $record->photo
                                    ? '<div class="flex justify-center"><img src="'.e(asset('storage/'.$record->photo)).'" alt="'.e($record->name).'" style="max-height: 500px; border-radius: 0.5rem;" /></div>'
                                    : '<p class="text-sm text-gray-500 text-center">Belum ada foto.</p>'
                            ))
                    ),
                Tables\Columns\ImageColumn::make('payment_proof')
                    ->label('Bukti Bayar')
                    ->square()
                    ->action(
                        Tables\Actions\Action::make('view_payment')
                            ->modalHeading('Bukti Transfer')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->disabled(fn ($record): bool => blank($record->payment_proof))
                            ->modalContent(fn ($record): HtmlString => new HtmlString(
                                $record->payment_proof
                                    ? '<div class="flex justify-center"><img src="'.e(asset('storage/'.$record->payment_proof)).'" alt="'.e($record->name).'" style="max-height: 500px; border-radius: 0.5rem;" /></div>'
                                    : '<p class="text-sm text-gray-500 text-center">Belum ada bukti transfer.</p>'
                            ))
                    ),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('WhatsApp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('division.name')
                    ->label('Divisi')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Kelas')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Diterima' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Diterima' => 'Diterima',
                        'Ditolak' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('division_id')
                    ->label('Divisi')
                    ->relationship('division', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Tinjau'),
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
            'index' => Pages\ListMemberRegistrations::route('/'),
            'edit' => Pages\EditMemberRegistration::route('/{record}/edit'),
        ];
    }
}
