<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Konten & Publikasi';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Galeri';

    protected static ?string $modelLabel = 'Galeri';

    protected static ?string $pluralModelLabel = 'Galeri Kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Galeri')
                        ->description('Unggah dokumentasi foto atau tautan video YouTube kegiatan sanggar.')
                        ->icon('heroicon-o-photo')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul (ID)')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('title_en')
                                ->label('Judul (EN)')
                                ->maxLength(255),
                            Forms\Components\ToggleButtons::make('type')
                                ->label('Tipe Media')
                                ->options([
                                    'photo' => 'Foto',
                                    'video' => 'Video YouTube',
                                ])
                                ->icons([
                                    'photo' => 'heroicon-m-photo',
                                    'video' => 'heroicon-m-play-circle',
                                ])
                                ->colors([
                                    'photo' => 'primary',
                                    'video' => 'danger',
                                ])
                                ->inline()
                                ->default('photo')
                                ->live()
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\FileUpload::make('image')
                                ->label('File Foto')
                                ->image()
                                ->disk('public')
                                ->directory('galleries')
                                ->imagePreviewHeight('240')
                                ->openable()
                                ->downloadable()
                                ->maxSize(5120)
                                ->visible(fn (Forms\Get $get): bool => ($get('type') ?? 'photo') === 'photo')
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('youtube_url')
                                ->label('Tautan YouTube')
                                ->placeholder('https://www.youtube.com/watch?v=... atau /shorts/...')
                                ->helperText('Mendukung link video YouTube (watch?v=..., youtu.be/..., atau shorts/...).')
                                ->url()
                                ->maxLength(255)
                                ->visible(fn (Forms\Get $get): bool => $get('type') === 'video')
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make('Pengaturan Tampil')
                        ->icon('heroicon-o-adjustments-horizontal')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\TextInput::make('sort_order')
                                ->label('Urutan Tampil')
                                ->helperText('Angka lebih kecil tampil lebih dahulu.')
                                ->required()
                                ->numeric()
                                ->default(0),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Pratinjau')
                    ->disk('public')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'video' ? 'Video' : 'Foto')
                    ->color(fn (string $state): string => $state === 'video' ? 'danger' : 'primary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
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
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe Media')
                    ->options([
                        'photo' => 'Foto',
                        'video' => 'Video',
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
