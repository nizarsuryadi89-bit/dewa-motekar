<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'admin';
    }

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $modelLabel = 'Pengaturan Web';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Umum')
                            ->schema([
                                Forms\Components\TextInput::make('site_name')
                                    ->label('Nama Situs'),
                                Forms\Components\FileUpload::make('logo')
                                    ->image()
                                    ->directory('settings'),
                                Forms\Components\Textarea::make('footer_description')
                                    ->label('Deskripsi Footer (ID)')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('footer_description_en')
                                    ->label('Deskripsi Footer (EN)')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('motto')
                                    ->label('Moto Yayasan')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('motto_en')
                                    ->label('Moto Yayasan (EN)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('announcement')
                                    ->label('Teks Pengumuman (Marquee)')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('announcement_en')
                                    ->label('Teks Pengumuman (EN)')
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Profil Perusahaan')
                            ->schema([
                                Forms\Components\RichEditor::make('about_us')
                                    ->label('Sejarah / Tentang Kami')
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('about_us_en')
                                    ->label('Tentang Kami (EN)')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('vision')
                                    ->label('Visi')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('vision_en')
                                    ->label('Visi (EN)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('mission')
                                    ->label('Misi')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('mission_en')
                                    ->label('Misi (EN)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('history')
                                    ->label('Sejarah')
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('history_en')
                                    ->label('Sejarah (EN)')
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('organizational_structure')
                                    ->label('Bagan Struktur Organisasi')
                                    ->image()
                                    ->directory('settings')
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Kontak & Sosial Media')
                            ->schema([
                                Forms\Components\Textarea::make('address')
                                    ->label('Alamat Lengkap')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('branch_locations')
                                    ->label('Lokasi Cabang')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('email')
                                    ->label('Alamat Email')
                                    ->email(),
                                Forms\Components\TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp'),
                                Forms\Components\TextInput::make('facebook_url')
                                    ->label('URL Facebook'),
                                Forms\Components\TextInput::make('instagram_url')
                                    ->label('URL Instagram'),
                                Forms\Components\TextInput::make('youtube_url')
                                    ->label('URL YouTube'),
                            ])->columns(2),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('site_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('logo')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('facebook_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('instagram_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('youtube_url')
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
