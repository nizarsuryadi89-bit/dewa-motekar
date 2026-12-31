<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\MakeupArtistResource\Pages;
use App\Models\MakeupArtist;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MakeupArtistResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = MakeupArtist::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Layanan & Program';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'MakeUP Artis';

    protected static ?string $modelLabel = 'MakeUP Artis';

    protected static ?string $pluralModelLabel = 'Katalog MakeUP Artis';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Profil MakeUP Artis')
                        ->icon('heroicon-o-sparkles')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama MakeUP Artis')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('specialty')
                                ->label('Spesialisasi (ID)')
                                ->placeholder('Contoh: Rias Tari Tradisional & Pengantin Sunda')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('specialty_en')
                                ->label('Spesialisasi (EN)')
                                ->maxLength(255),
                            Forms\Components\Textarea::make('bio')
                                ->label('Deskripsi / Portofolio (ID)')
                                ->rows(3)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('bio_en')
                                ->label('Deskripsi / Portofolio (EN)')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Tarif & Kontak WA')
                                ->icon('heroicon-o-banknotes')
                                ->schema([
                                    Forms\Components\TextInput::make('price')
                                        ->label('Tarif / Jasa (Rp)')
                                        ->numeric()
                                        ->prefix('Rp'),
                                    Forms\Components\TextInput::make('whatsapp_number')
                                        ->label('Nomor WhatsApp MUA')
                                        ->helperText('Kosongkan untuk memakai nomor WhatsApp utama sanggar.')
                                        ->tel()
                                        ->maxLength(30),
                                    Forms\Components\TextInput::make('sort_order')
                                        ->label('Urutan Tampil')
                                        ->numeric()
                                        ->default(0),
                                    Forms\Components\Toggle::make('is_active')
                                        ->label('Aktif di Katalog')
                                        ->default(true),
                                ]),
                            Forms\Components\Section::make('Foto MakeUP Artis')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('photo')
                                        ->label('Foto')
                                        ->image()
                                        ->disk('public')
                                        ->directory('makeup-artists')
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
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama MUA')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('specialty')
                    ->label('Spesialisasi')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Tarif')
                    ->money('IDR')
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMakeupArtists::route('/'),
            'create' => Pages\CreateMakeupArtist::route('/create'),
            'edit' => Pages\EditMakeupArtist::route('/{record}/edit'),
        ];
    }
}
