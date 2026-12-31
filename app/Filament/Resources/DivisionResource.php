<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\DivisionResource\Pages;
use App\Models\Division;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class DivisionResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Division::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Layanan & Program';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Divisi Seni';

    protected static ?string $modelLabel = 'Divisi';

    protected static ?string $pluralModelLabel = 'Divisi Seni';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Informasi Divisi')
                        ->description('Profil divisi atau kelas seni yang tersedia di Dewa Motekar.')
                        ->icon('heroicon-o-squares-2x2')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Divisi (ID)')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            Forms\Components\TextInput::make('name_en')
                                ->label('Nama Divisi (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('description')
                                ->label('Deskripsi (ID)')
                                ->rows(4)
                                ->columnSpanFull(),
                            Forms\Components\Textarea::make('description_en')
                                ->label('Deskripsi (EN)')
                                ->rows(4)
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make('Foto Divisi')
                        ->description('Gambar sampul untuk kartu divisi di beranda.')
                        ->icon('heroicon-o-photo')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label('Foto Divisi')
                                ->image()
                                ->directory('divisions')
                                ->imagePreviewHeight('220')
                                ->openable()
                                ->downloadable()
                                ->maxSize(5120),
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
                    ->label('Nama Divisi')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->color('gray')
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
            'index' => Pages\ListDivisions::route('/'),
            'create' => Pages\CreateDivision::route('/create'),
            'edit' => Pages\EditDivision::route('/{record}/edit'),
        ];
    }
}
