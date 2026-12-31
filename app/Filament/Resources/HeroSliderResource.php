<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\HeroSliderResource\Pages;
use App\Models\HeroSlider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSliderResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = HeroSlider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?string $navigationGroup = 'Konten & Publikasi';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Hero Slider';

    protected static ?string $modelLabel = 'Hero Slider';

    protected static ?string $pluralModelLabel = 'Hero Slider';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Konten Hero Slider')
                        ->description('Teks utama dan foto banner untuk tampilan awal beranda website.')
                        ->icon('heroicon-o-rectangle-group')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Slide (ID)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('title_en')
                                ->label('Judul Slide (EN)')
                                ->maxLength(255),
                            Forms\Components\Textarea::make('subtitle')
                                ->label('Subjudul (ID)')
                                ->rows(2),
                            Forms\Components\Textarea::make('subtitle_en')
                                ->label('Subjudul (EN)')
                                ->rows(2),
                            Forms\Components\FileUpload::make('image')
                                ->label('Gambar Banner')
                                ->image()
                                ->directory('sliders')
                                ->imagePreviewHeight('240')
                                ->openable()
                                ->downloadable()
                                ->maxSize(5120)
                                ->required()
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make('Pengaturan Slide')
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
                            Forms\Components\Toggle::make('is_active')
                                ->label('Aktifkan Slide')
                                ->default(true)
                                ->required(),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Banner')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->weight('semibold')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subtitle')
                    ->label('Subjudul')
                    ->limit(40)
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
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
            'index' => Pages\ListHeroSliders::route('/'),
            'create' => Pages\CreateHeroSlider::route('/create'),
            'edit' => Pages\EditHeroSlider::route('/{record}/edit'),
        ];
    }
}
