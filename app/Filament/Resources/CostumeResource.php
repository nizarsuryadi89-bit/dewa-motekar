<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\CostumeResource\Pages;
use App\Models\Costume;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CostumeResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Costume::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Sewa Kostum';

    protected static ?string $navigationGroup = 'Layanan & Program';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Kostum';

    protected static ?string $pluralModelLabel = 'Sewa Kostum';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Informasi Kostum')
                        ->description('Nama, slug, dan deskripsi koleksi kostum tradisional maupun modern.')
                        ->icon('heroicon-o-shopping-bag')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Kostum (ID)')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            Forms\Components\TextInput::make('name_en')
                                ->label('Nama Kostum (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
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
                            Forms\Components\Section::make('Detail Penyewaan')
                                ->icon('heroicon-o-tag')
                                ->schema([
                                    Forms\Components\TextInput::make('price')
                                        ->label('Harga Sewa / Hari (Rp)')
                                        ->required()
                                        ->numeric()
                                        ->default(0)
                                        ->prefix('Rp'),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('size')
                                            ->label('Ukuran')
                                            ->placeholder('All Size'),
                                        Forms\Components\TextInput::make('stock')
                                            ->label('Stok')
                                            ->required()
                                            ->numeric()
                                            ->default(1),
                                    ]),
                                    Forms\Components\Toggle::make('is_available')
                                        ->label('Tersedia untuk Disewa')
                                        ->default(true)
                                        ->required(),
                                ]),
                            Forms\Components\Section::make('Foto Kostum')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('Foto Kostum')
                                        ->image()
                                        ->directory('costumes')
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
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kostum')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('size')
                    ->label('Ukuran')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_available')
                    ->label('Status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Tersedia untuk Disewa'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListCostumes::route('/'),
            'create' => Pages\CreateCostume::route('/create'),
            'edit' => Pages\EditCostume::route('/{record}/edit'),
        ];
    }
}
