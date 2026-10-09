<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MemberRegistrationResource\Pages;
use App\Filament\Resources\MemberRegistrationResource\RelationManagers;
use App\Models\MemberRegistration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MemberRegistrationResource extends Resource
{
    protected static ?string $model = MemberRegistration::class;

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canEdit($record): bool
    {
        return true;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->role === 'admin';
    }

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';
    protected static ?string $navigationGroup = 'Pendaftaran & Pesan';
    protected static ?string $modelLabel = 'Pendaftar';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->disabled()
                    ->required(),
                Forms\Components\TextInput::make('email')
                    ->disabled()
                    ->email(),
                Forms\Components\TextInput::make('phone')
                    ->disabled()
                    ->tel()
                    ->required(),
                Forms\Components\Select::make('division_id')
                    ->relationship('division', 'name')
                    ->disabled()
                    ->required(),
                Forms\Components\TextInput::make('class_name')
                    ->label('Kelas')
                    ->disabled()
                    ->required(),
                Forms\Components\TextInput::make('birth_place')
                    ->label('Tempat Lahir')
                    ->disabled()
                    ->required(),
                Forms\Components\DatePicker::make('birth_date')
                    ->label('Tanggal Lahir')
                    ->disabled()
                    ->required(),
                Forms\Components\Textarea::make('address')
                    ->disabled()
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('reason')
                    ->disabled()
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Diterima' => 'Diterima',
                        'Ditolak' => 'Ditolak',
                    ])
                    ->required(),
                Forms\Components\FileUpload::make('photo')
                    ->label('Foto Pendaftar')
                    ->image()
                    ->directory('members')
                    ->maxSize(5120),
                Forms\Components\FileUpload::make('payment_proof')
                    ->label('Bukti Transfer')
                    ->image()
                    ->directory('payment_proofs')
                    ->maxSize(5120),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->action(
                        Tables\Actions\Action::make('view_photo')
                            ->modalHeading('Foto Pendaftar')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->modalContent(fn ($record) => new \Illuminate\Support\HtmlString('<div class="flex justify-center"><img src="' . asset('storage/' . $record->photo) . '" style="max-height: 500px; border-radius: 0.5rem;" /></div>'))
                    ),
                Tables\Columns\ImageColumn::make('payment_proof')
                    ->label('Bukti Bayar')
                    ->square()
                    ->action(
                        Tables\Actions\Action::make('view_payment')
                            ->modalHeading('Bukti Transfer')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->modalContent(fn ($record) => new \Illuminate\Support\HtmlString('<div class="flex justify-center"><img src="' . asset('storage/' . $record->payment_proof) . '" style="max-height: 500px; border-radius: 0.5rem;" /></div>'))
                    ),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('division.name')
                    ->label('Divisi')
                    ->sortable(),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Kelas')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Diterima' => 'success',
                        'Ditolak' => 'danger',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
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
            'index' => Pages\ListMemberRegistrations::route('/'),
            'edit' => Pages\EditMemberRegistration::route('/{record}/edit'),
        ];
    }
}
