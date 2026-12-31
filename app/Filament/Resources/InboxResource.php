<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\InboxResource\Pages;
use App\Models\Inbox;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InboxResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Inbox::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationGroup = 'Komunikasi & Sistem';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pesan Masuk';

    protected static ?string $modelLabel = 'Pesan Masuk';

    protected static ?string $pluralModelLabel = 'Pesan Masuk';

    public static function getNavigationBadge(): ?string
    {
        $unread = static::getModel()::where('is_read', false)->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    Forms\Components\Section::make('Detail Pesan Masuk')
                        ->description('Pesan yang dikirim pengunjung melalui formulir kontak website.')
                        ->icon('heroicon-o-inbox')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ])
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Pengirim')
                                ->prefixIcon('heroicon-m-user')
                                ->disabled(),
                            Forms\Components\TextInput::make('email')
                                ->label('Email')
                                ->prefixIcon('heroicon-m-envelope')
                                ->placeholder('-')
                                ->email()
                                ->disabled(),
                            Forms\Components\TextInput::make('phone')
                                ->label('Nomor Telepon / WA')
                                ->prefixIcon('heroicon-m-phone')
                                ->placeholder('-')
                                ->tel()
                                ->disabled(),
                            Forms\Components\TextInput::make('subject')
                                ->label('Subjek')
                                ->disabled(),
                            Forms\Components\Textarea::make('message')
                                ->label('Isi Pesan')
                                ->rows(5)
                                ->disabled()
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make('Status Pesan')
                        ->icon('heroicon-o-check-circle')
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 1,
                        ])
                        ->schema([
                            Forms\Components\Toggle::make('is_read')
                                ->label('Tandai Sudah Dibaca')
                                ->required(),
                            Forms\Components\Placeholder::make('received_at')
                                ->label('Waktu Diterima')
                                ->content(fn (?Inbox $record): string => $record?->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-'),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Pengirim')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->limit(36)
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Dibaca')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diterima')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Sudah Dibaca'),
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
            'index' => Pages\ListInboxes::route('/'),
            'create' => Pages\CreateInbox::route('/create'),
            'edit' => Pages\EditInbox::route('/{record}/edit'),
        ];
    }
}
