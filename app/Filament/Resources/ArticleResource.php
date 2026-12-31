<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ArticleResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Konten & Publikasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Artikel & Berita';

    protected static ?string $modelLabel = 'Artikel';

    protected static ?string $pluralModelLabel = 'Artikel & Berita';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Konten Artikel')
                        ->description('Tulis judul dan isi berita dalam bahasa Indonesia dan Inggris.')
                        ->icon('heroicon-o-newspaper')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Artikel (ID)')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            Forms\Components\TextInput::make('title_en')
                                ->label('Judul Artikel (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('content')
                                ->label('Isi Artikel (ID)')
                                ->required()
                                ->columnSpanFull(),
                            Forms\Components\RichEditor::make('content_en')
                                ->label('Isi Artikel (EN)')
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Group::make()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Section::make('Status Publikasi')
                                ->icon('heroicon-o-globe-alt')
                                ->schema([
                                    Forms\Components\Toggle::make('is_published')
                                        ->label('Publikasikan Artikel')
                                        ->helperText('Nonaktifkan untuk menyimpan sebagai draft.')
                                        ->default(true)
                                        ->required(),
                                    Forms\Components\DateTimePicker::make('published_at')
                                        ->label('Tanggal Publikasi')
                                        ->displayFormat('d F Y, H:i')
                                        ->native(false)
                                        ->default(now()),
                                ]),
                            Forms\Components\Section::make('Gambar Utama')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('thumbnail')
                                        ->label('Thumbnail')
                                        ->image()
                                        ->directory('articles')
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
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Artikel')
                    ->weight('semibold')
                    ->limit(45)
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('-')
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
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
