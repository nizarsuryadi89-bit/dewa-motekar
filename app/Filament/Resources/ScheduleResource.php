<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    public static function canViewAny(): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || (auth()->user()?->isPelatih() ?? false);
    }

    public static function canView(Model $record): bool
    {
        return (auth()->user()?->isAdmin() ?? false) || $record->user_id === auth()->id();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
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

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Operasional Sanggar';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Jadwal Latihan';

    protected static ?string $modelLabel = 'Jadwal Latihan';

    protected static ?string $pluralModelLabel = 'Jadwal Latihan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Jadwal Latihan')
                        ->description('Atur hari, jam latihan, nama kegiatan, dan lokasi pelaksanaan.')
                        ->icon('heroicon-o-calendar-days')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\Select::make('day')
                                ->label('Hari ke-1')
                                ->options([
                                    'Senin' => 'Senin',
                                    'Selasa' => 'Selasa',
                                    'Rabu' => 'Rabu',
                                    'Kamis' => 'Kamis',
                                    'Jumat' => 'Jumat',
                                    'Sabtu' => 'Sabtu',
                                    'Minggu' => 'Minggu',
                                ])
                                ->native(false)
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\TimePicker::make('start_time')
                                ->label('Jam Mulai (Hari ke-1)')
                                ->seconds(false)
                                ->required(),
                            Forms\Components\TimePicker::make('end_time')
                                ->label('Jam Selesai (Hari ke-1)')
                                ->seconds(false)
                                ->required(),
                            Forms\Components\Toggle::make('has_second_day')
                                ->label('Latihan 2x Seminggu (Tambah Hari ke-2)')
                                ->helperText('Aktifkan jika kelas ini berlatih di 2 hari berbeda dengan jam masing-masing.')
                                ->live()
                                ->dehydrated(false)
                                ->columnSpanFull(),
                            Forms\Components\Grid::make([
                                'default' => 1,
                                'md' => 3,
                            ])
                                ->visible(fn (Forms\Get $get): bool => (bool) $get('has_second_day'))
                                ->columnSpanFull()
                                ->schema([
                                    Forms\Components\Select::make('second_day')
                                        ->label('Hari ke-2')
                                        ->options([
                                            'Senin' => 'Senin',
                                            'Selasa' => 'Selasa',
                                            'Rabu' => 'Rabu',
                                            'Kamis' => 'Kamis',
                                            'Jumat' => 'Jumat',
                                            'Sabtu' => 'Sabtu',
                                            'Minggu' => 'Minggu',
                                        ])
                                        ->native(false)
                                        ->different('day')
                                        ->required(fn (Forms\Get $get): bool => (bool) $get('has_second_day'))
                                        ->dehydrated(false),
                                    Forms\Components\TimePicker::make('second_start_time')
                                        ->label('Jam Mulai (Hari ke-2)')
                                        ->seconds(false)
                                        ->required(fn (Forms\Get $get): bool => (bool) $get('has_second_day'))
                                        ->dehydrated(false),
                                    Forms\Components\TimePicker::make('second_end_time')
                                        ->label('Jam Selesai (Hari ke-2)')
                                        ->seconds(false)
                                        ->required(fn (Forms\Get $get): bool => (bool) $get('has_second_day'))
                                        ->dehydrated(false),
                                ]),
                            Forms\Components\TextInput::make('activity')
                                ->label('Kegiatan / Kelas (ID)')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('activity_en')
                                ->label('Kegiatan / Kelas (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('location')
                                ->label('Lokasi Latihan (ID)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('location_en')
                                ->label('Lokasi Latihan (EN)')
                                ->maxLength(255),
                        ]),

                    Forms\Components\Section::make('Penugasan & Status')
                        ->description('Tentukan pelatih pengampu dan visibilitas jadwal.')
                        ->icon('heroicon-o-user-circle')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Select::make('coaches')
                                ->label('Pelatih Pengampu (Maks. 2)')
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
                                ->afterStateUpdated(function (?array $state, Forms\Set $set): void {
                                    $firstId = $state[0] ?? null;
                                    $employee = $firstId ? \App\Models\Employee::find($firstId) : null;
                                    $set('employee_id', $firstId);
                                    $set('user_id', $employee?->user_id);
                                }),
                            Forms\Components\Hidden::make('employee_id'),
                            Forms\Components\Hidden::make('user_id'),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Jadwal Aktif')
                                ->helperText('Nonaktifkan jika kelas sedang libur sementara.')
                                ->default(true),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day')
                    ->label('Hari')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_time')
                    ->label('Mulai')
                    ->time('H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_time')
                    ->label('Selesai')
                    ->time('H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('activity')
                    ->label('Kegiatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coach_name')
                    ->label('Pelatih')
                    ->state(function (Schedule $record): string {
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
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('day')
                    ->label('Hari')
                    ->options([
                        'Senin' => 'Senin',
                        'Selasa' => 'Selasa',
                        'Rabu' => 'Rabu',
                        'Kamis' => 'Kamis',
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                        'Minggu' => 'Minggu',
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit' => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
