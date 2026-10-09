<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Filament\Resources\AchievementResource\RelationManagers;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        if (auth()->user()->role === 'pelatih') {
            return parent::getEloquentQuery()->where('user_id', auth()->id());
        }
        return parent::getEloquentQuery();
    }

    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Tampilan Website';
    protected static ?string $modelLabel = 'Prestasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('Kategori Prestasi')
                    ->options([
                        'Sanggar' => 'Prestasi Sanggar',
                        'Siswa' => 'Prestasi Siswa',
                    ])
                    ->default('Sanggar')
                    ->live()
                    ->required(),
                Forms\Components\Select::make('member_registration_id')
                    ->relationship('student', 'name', fn ($query) => $query->where('status', 'Diterima'))
                    ->label('Nama Siswa')
                    ->visible(fn (Forms\Get $get) => $get('type') === 'Siswa')
                    ->required(fn (Forms\Get $get) => $get('type') === 'Siswa'),
                Forms\Components\TextInput::make('title')
                    ->label('Judul Prestasi (ID)')
                    ->required(),
                Forms\Components\TextInput::make('title_en')
                    ->label('Judul Prestasi (EN)'),
                Forms\Components\TextInput::make('year')
                    ->label('Tahun')
                    ->required(),
                Forms\Components\TextInput::make('organizer')
                    ->label('Penyelenggara / Tingkat (ID)'),
                Forms\Components\TextInput::make('organizer_en')
                    ->label('Penyelenggara / Tingkat (EN)'),
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),
                Forms\Components\RichEditor::make('description')
                    ->label('Deskripsi (ID)')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('description_en')
                    ->label('Deskripsi (EN)')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image')
                    ->label('Foto / Dokumentasi')
                    ->image()
                    ->directory('achievements'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sanggar' => 'primary',
                        'Siswa' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('student.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->searchable(),
                Tables\Columns\TextColumn::make('organizer')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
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
                //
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
