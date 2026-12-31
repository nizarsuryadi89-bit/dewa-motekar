<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Komunikasi & Sistem';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pengaturan Web';

    protected static ?string $modelLabel = 'Pengaturan Web';

    protected static ?string $pluralModelLabel = 'Pengaturan Web';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Pengaturan')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Umum')
                            ->icon('heroicon-o-globe-alt')
                            ->columns(2)
                            ->schema([
                                Forms\Components\TextInput::make('site_name')
                                    ->label('Nama Situs')
                                    ->maxLength(255),
                                Forms\Components\FileUpload::make('logo')
                                    ->label('Logo Situs')
                                    ->image()
                                    ->directory('settings')
                                    ->imagePreviewHeight('120')
                                    ->openable()
                                    ->downloadable()
                                    ->maxSize(5120),
                                Forms\Components\TextInput::make('motto')
                                    ->label('Moto Yayasan (ID)')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('motto_en')
                                    ->label('Moto Yayasan (EN)')
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('footer_description')
                                    ->label('Deskripsi Footer (ID)')
                                    ->rows(3),
                                Forms\Components\Textarea::make('footer_description_en')
                                    ->label('Deskripsi Footer (EN)')
                                    ->rows(3),
                                Forms\Components\Textarea::make('announcement')
                                    ->label('Teks Pengumuman (ID)')
                                    ->rows(2),
                                Forms\Components\Textarea::make('announcement_en')
                                    ->label('Teks Pengumuman (EN)')
                                    ->rows(2),
                            ]),
                        Forms\Components\Tabs\Tab::make('Profil Yayasan')
                            ->icon('heroicon-o-building-library')
                            ->columns(2)
                            ->schema([
                                Forms\Components\RichEditor::make('about_us')
                                    ->label('Selayang Pandang / Tentang Kami (ID)')
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('about_us_en')
                                    ->label('Selayang Pandang / Tentang Kami (EN)')
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('vision')
                                    ->label('Visi (ID)')
                                    ->rows(4),
                                Forms\Components\Textarea::make('vision_en')
                                    ->label('Visi (EN)')
                                    ->rows(4),
                                Forms\Components\Textarea::make('mission')
                                    ->label('Misi (ID)')
                                    ->rows(4),
                                Forms\Components\Textarea::make('mission_en')
                                    ->label('Misi (EN)')
                                    ->rows(4),
                                Forms\Components\RichEditor::make('history')
                                    ->label('Sejarah (ID)')
                                    ->columnSpanFull(),
                                Forms\Components\RichEditor::make('history_en')
                                    ->label('Sejarah (EN)')
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('organizational_structure')
                                    ->label('Bagan Struktur Organisasi')
                                    ->image()
                                    ->directory('settings')
                                    ->imagePreviewHeight('240')
                                    ->openable()
                                    ->downloadable()
                                    ->maxSize(5120)
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Kontak & Sosial Media')
                            ->icon('heroicon-o-phone')
                            ->columns(2)
                            ->schema([
                                Forms\Components\Textarea::make('address')
                                    ->label('Alamat Lengkap')
                                    ->rows(3),
                                Forms\Components\Textarea::make('branch_locations')
                                    ->label('Lokasi Cabang')
                                    ->rows(3),
                                Forms\Components\TextInput::make('email')
                                    ->label('Alamat Email')
                                    ->prefixIcon('heroicon-m-envelope')
                                    ->email(),
                                Forms\Components\TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp')
                                    ->prefixIcon('heroicon-m-phone'),
                                Forms\Components\TextInput::make('facebook_url')
                                    ->label('URL Facebook')
                                    ->url()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('instagram_url')
                                    ->label('URL Instagram')
                                    ->url()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('youtube_url')
                                    ->label('URL YouTube')
                                    ->url()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular(),
                Tables\Columns\TextColumn::make('site_name')
                    ->label('Nama Situs')
                    ->weight('semibold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->label('WhatsApp')
                    ->placeholder('-')
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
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
