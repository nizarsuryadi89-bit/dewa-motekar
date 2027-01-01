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
                    ->description('Pilih tanggal latihan, kategori nonoman, dan pelatih untuk mencatat kehadiran.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->columns(3)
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
                        Forms\Components\Select::make('coaches')
                            ->label('Pelatih (Maks. 2)')
                            ->placeholder('Pilih hingga 2 pelatih...')
                            ->relationship(
                                'coaches',
                                'name',
                                fn (Builder $query) => $query->where('is_active', true)->where('role_type', 'pelatih')->orderBy('name'),
                            )
                            ->multiple()
                            ->maxItems(2)
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (?array $state, Forms\Set $set) => $set('employee_id', $state[0] ?? null))
                            ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
                        Forms\Components\Hidden::make('employee_id'),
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
                Tables\Columns\TextColumn::make('coach_name')
                    ->label('Pelatih')
                    ->state(function (Attendance $record): string {
                        $names = $record->coaches->pluck('name');

                        if ($names->isNotEmpty()) {
                            return $names->implode(', ');
                        }

                        return $record->coach?->name ?? $record->user?->name ?? '-';
                    })
                    ->searchable(query: function (Builder $query, string $search): void {
                        $query->whereHas('coaches', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('coach', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"));
                    }),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('class_name')
                    ->label('Kategori Nonoman')
                    ->options(self::NONOMAN_CATEGORIES),
                Tables\Filters\SelectFilter::make('coaches')
                    ->label('Pelatih')
                    ->relationship('coaches', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('assignCoach')
                        ->label('Ubah Pelatih')
                        ->icon('heroicon-o-user-circle')
                        ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                        ->form([
                            Forms\Components\Select::make('employee_ids')
                                ->label('Pilih Pelatih (Maks. 2)')
                                ->options(fn (): array => \App\Models\Employee::query()
                                    ->where('is_active', true)
                                    ->where('role_type', 'pelatih')
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->all())
                                ->multiple()
                                ->maxItems(2)
                                ->searchable()
                                ->required(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data): void {
                            $ids = $data['employee_ids'] ?? [];
                            $firstId = $ids[0] ?? null;
                            $records->each(function (Attendance $record) use ($ids, $firstId): void {
                                $record->update(['employee_id' => $firstId]);
                                $record->coaches()->sync($ids);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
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
