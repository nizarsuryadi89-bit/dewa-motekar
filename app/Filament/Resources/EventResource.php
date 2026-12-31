<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationGroup = 'Konten & Publikasi';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Agenda & Acara';

    protected static ?string $modelLabel = 'Agenda';

    protected static ?string $pluralModelLabel = 'Agenda & Acara';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Acara')
                        ->description('Informasi nama acara, lokasi, dan deskripsi lengkap kegiatan.')
                        ->icon('heroicon-o-calendar')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Acara (ID)')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            Forms\Components\TextInput::make('name_en')
                                ->label('Nama Acara (EN)')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('location')
                                ->label('Lokasi (ID)')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\TextInput::make('location_en')
                                ->label('Lokasi (EN)')
                                ->maxLength(255),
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
                            Forms\Components\Section::make('Jadwal Pelaksanaan')
                                ->icon('heroicon-o-clock')
                                ->schema([
                                    Forms\Components\DatePicker::make('event_date')
                                        ->label('Tanggal Acara')
                                        ->displayFormat('d F Y')
                                        ->native(false)
                                        ->required(),
                                    Forms\Components\TimePicker::make('event_time')
                                        ->label('Waktu Acara')
                                        ->seconds(false),
                                ]),
                            Forms\Components\Section::make('Poster Acara')
                                ->icon('heroicon-o-photo')
                                ->schema([
                                    Forms\Components\FileUpload::make('poster')
                                        ->label('Poster')
                                        ->image()
                                        ->directory('events')
                                        ->imagePreviewHeight('220')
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
                Tables\Columns\ImageColumn::make('poster')
                    ->label('Poster')
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Acara')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('event_time')
                    ->label('Waktu')
                    ->time('H:i')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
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
            ->defaultSort('event_date', 'desc')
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
