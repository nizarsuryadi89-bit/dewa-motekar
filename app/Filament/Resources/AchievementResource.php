<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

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

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'Konten & Publikasi';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Prestasi';

    protected static ?string $modelLabel = 'Prestasi';

    protected static ?string $pluralModelLabel = 'Prestasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Prestasi')
                        ->description('Catat judul penghargaan, tahun, penyelenggara, dan deskripsi.')
                        ->icon('heroicon-o-trophy')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Prestasi (ID)')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('title_en')
                                ->label('Judul Prestasi (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('year')
                                ->label('Tahun')
                                ->required()
                                ->maxLength(10),
                            Forms\Components\TextInput::make('organizer')
                                ->label('Penyelenggara / Tingkat (ID)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('organizer_en')
                                ->label('Penyelenggara / Tingkat (EN)')
                                ->maxLength(255)
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('description')
                                ->label('Deskripsi (ID)')
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('description_en')
                                ->label('Deskripsi (EN)')
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Kategori & Penerima')
                                ->icon('heroicon-o-academic-cap')
                                ->schema([
                                    Forms\Components\ToggleButtons::make('type')
                                        ->label('Kategori Prestasi')
                                        ->options([
                                            'Sanggar' => 'Sanggar',
                                            'Siswa' => 'Siswa',
                                        ])
                                        ->icons([
                                            'Sanggar' => 'heroicon-m-building-library',
                                            'Siswa' => 'heroicon-m-user',
                                        ])
                                        ->colors([
                                            'Sanggar' => 'primary',
                                            'Siswa' => 'success',
                                        ])
                                        ->inline()
                                        ->default('Sanggar')
                                        ->live()
                                        ->required(),
                                    Forms\Components\Select::make('staff_id')
                                        ->relationship(
                                            'nonoman',
                                            'name',
                                            fn (Builder $query) => $query->where('category', 'sanggar')->orderBy('name'),
                                        )
                                        ->getOptionLabelFromRecordUsing(fn (\App\Models\Staff $record): string => $record->class_name
                                            ? "{$record->name} ({$record->class_name})"
                                            : $record->name)
                                        ->label('Nama Siswa (Nonoman)')
                                        ->searchable(['name', 'class_name', 'school'])
                                        ->visible(fn (Forms\Get $get) => $get('type') === 'Siswa')
                                        ->required(fn (Forms\Get $get) => $get('type') === 'Siswa'),
                                ]),
                            Forms\Components\Section::make('Dokumentasi')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('Foto / Piala / Sertifikat')
                                        ->image()
                                        ->disk('public')
                                        ->directory('achievements')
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
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sanggar' => 'primary',
                        'Siswa' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Prestasi')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nonoman.name')
                    ->label('Nama Siswa')
                    ->state(fn (Achievement $record): ?string => $record->nonoman?->name ?? $record->student?->name)
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                Tables\Columns\TextColumn::make('organizer')
                    ->label('Penyelenggara')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Kategori')
                    ->options([
                        'Sanggar' => 'Prestasi Sanggar',
                        'Siswa' => 'Prestasi Siswa',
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
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
