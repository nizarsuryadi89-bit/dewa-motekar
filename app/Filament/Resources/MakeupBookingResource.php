<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\MakeupBookingResource\Pages;
use App\Models\MakeupBooking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MakeupBookingResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = MakeupBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Layanan & Program';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Booking MakeUP';

    protected static ?string $modelLabel = 'Booking MakeUP';

    protected static ?string $pluralModelLabel = 'Jadwal Booking MakeUP';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Booking MakeUP Artis')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('makeup_artist_id')
                            ->label('MakeUP Artis')
                            ->relationship('makeupArtist', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('booking_date')
                            ->label('Tanggal Booking')
                            ->displayFormat('d F Y')
                            ->native(false)
                            ->required(),
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Nama Pemesan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('customer_phone')
                            ->label('Nomor WhatsApp Pemesan')
                            ->tel()
                            ->required()
                            ->maxLength(30),
                        Forms\Components\Select::make('status')
                            ->label('Status Booking')
                            ->options([
                                'booked' => 'Terbooking',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan (Buka Slot)',
                            ])
                            ->default('booked')
                            ->required(),
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Acara')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('booking_date', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('booking_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('makeupArtist.name')
                    ->label('MakeUP Artis')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pemesan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_phone')
                    ->label('WhatsApp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'booked' => 'Terbooking',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'booked' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('makeup_artist_id')
                    ->label('MakeUP Artis')
                    ->relationship('makeupArtist', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'booked' => 'Terbooking',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMakeupBookings::route('/'),
            'create' => Pages\CreateMakeupBooking::route('/create'),
            'edit' => Pages\EditMakeupBooking::route('/{record}/edit'),
        ];
    }
}
