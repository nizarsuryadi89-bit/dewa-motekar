<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Layanan & Program';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pelayanan';

    protected static ?string $modelLabel = 'Pelayanan';

    protected static ?string $pluralModelLabel = 'Pelayanan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Layanan')
                        ->description('Informasi nama dan deskripsi layanan profesional sanggar.')
                        ->icon('heroicon-o-briefcase')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Layanan (ID)')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            Forms\Components\TextInput::make('name_en')
                                ->label('Nama Layanan (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->helperText('Slug menu: sanggar-tari, upacara-adat, siraman, sisingaan, bintang-tamu, makeup-tari')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('description')
                                ->label('Deskripsi (ID)')
                                ->required()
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
                            Forms\Components\Section::make('Tarif & Status')
                                ->icon('heroicon-o-banknotes')
                                ->schema([
                                    Forms\Components\TextInput::make('price')
                                        ->label('Estimasi Tarif (Rp)')
                                        ->numeric()
                                        ->prefix('Rp'),
                                    Forms\Components\Toggle::make('is_available')
                                        ->label('Layanan Tersedia')
                                        ->default(true)
                                        ->required(),
                                ]),
                            Forms\Components\Section::make('Media Layanan')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('Foto Layanan')
                                        ->image()
                                        ->disk('public')
                                        ->directory('services')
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Layanan')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Estimasi Tarif')
                    ->money('IDR')
                    ->placeholder('-')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_available')
                    ->label('Tersedia')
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
            ->filters([
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Ketersediaan'),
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
            ServiceResource\RelationManagers\ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
