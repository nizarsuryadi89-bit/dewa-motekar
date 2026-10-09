<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CostumeResource\Pages;
use App\Filament\Resources\CostumeResource\RelationManagers;
use App\Models\Costume;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CostumeResource extends Resource
{
    protected static ?string $model = Costume::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Sewa Kostum';
    protected static ?string $navigationGroup = 'Layanan';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kostum')
                    ->schema([
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Kostum (ID)')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                            Forms\Components\TextInput::make('name_en')
                                ->label('Nama Kostum (EN)'),
                        ]),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        
                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\RichEditor::make('description')
                                ->label('Deskripsi (ID)')
                                ->columnSpan(1),
                            Forms\Components\RichEditor::make('description_en')
                                ->label('Deskripsi (EN)')
                                ->columnSpan(1),
                        ]),
                    ]),
                
                Forms\Components\Section::make('Detail Penyewaan')
                    ->schema([
                        Forms\Components\Grid::make(3)->schema([
                            Forms\Components\TextInput::make('price')
                                ->label('Harga Sewa (Rp)')
                                ->required()
                                ->numeric()
                                ->default(0)
                                ->prefix('Rp'),
                            Forms\Components\TextInput::make('size')
                                ->label('Ukuran (S/M/L/XL/All Size)')
                                ->placeholder('Contoh: All Size'),
                            Forms\Components\TextInput::make('stock')
                                ->label('Stok')
                                ->required()
                                ->numeric()
                                ->default(1),
                        ]),
                        
                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Kostum')
                            ->image()
                            ->directory('costumes')
                            ->columnSpanFull(),
                            
                        Forms\Components\Toggle::make('is_available')
                            ->label('Tersedia untuk Disewa')
                            ->default(true)
                            ->required(),
                    ])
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
                //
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
