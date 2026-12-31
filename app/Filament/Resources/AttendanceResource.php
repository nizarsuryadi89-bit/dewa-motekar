<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Filament\Resources\AttendanceResource\RelationManagers;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Operasional Sanggar';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Absensi Latihan';

    protected static ?string $modelLabel = 'Absensi';

    protected static ?string $pluralModelLabel = 'Absensi Latihan';

    public static function canViewAny(): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || (auth()->user()?->isPelatih() ?? false);
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canView(Model $record): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || $record->user_id === auth()->id();
    }

    public static function canEdit(Model $record): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || $record->user_id === auth()->id();
    }

    public static function canDelete(Model $record): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || $record->user_id === auth()->id();
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        if (auth()->user()?->isPelatih()) {
            return parent::getEloquentQuery()->where('user_id', auth()->id());
        }

        return parent::getEloquentQuery();
    }

    public const NONOMAN_CATEGORIES = [
        'TKBalita Kijang' => 'TKBalita Kijang',
        'TKBalita Nyi Bentang' => 'TKBalita Nyi Bentang',
        'SD Pemula' => 'SD Pemula',
        'SD Madya A' => 'SD Madya A',
        'SD Madya B' => 'SD Madya B',
        'SD Madya C' => 'SD Madya C',
        'SD Mahir' => 'SD Mahir',
        'Dewasa Madya' => 'Dewasa Madya',
        'Dewasa Mahir' => 'Dewasa Mahir',
        'Putra' => 'Putra',
    ];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Sesi Absensi')
                    ->description('Pilih tanggal latihan dan kategori nonoman untuk mencatat kehadiran.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal Latihan')
                            ->displayFormat('d F Y')
                            ->native(false)
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('class_name')
                            ->label('Kategori Nonoman')
                            ->options(self::NONOMAN_CATEGORIES)
                            ->searchable()
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Kategori Nonoman')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pelatih')
                    ->searchable(),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('class_name')
                    ->label('Kategori Nonoman')
                    ->options(self::NONOMAN_CATEGORIES),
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
            RelationManagers\DetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
