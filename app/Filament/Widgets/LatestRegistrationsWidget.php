<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\MemberRegistrationResource;
use App\Models\MemberRegistration;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestRegistrationsWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                MemberRegistration::query()
                    ->with('division')
                    ->latest()
                    ->limit(5)
            )
            ->heading('Pendaftar Anggota Terbaru')
            ->description('Daftar calon anggota terbaru yang masuk melalui formulir website.')
            ->paginated(false)
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(fn (MemberRegistration $record): string => 'https://ui-avatars.com/api/?name='.urlencode($record->name).'&background=9e1b32&color=e5cfa0'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->weight('semibold'),
                Tables\Columns\TextColumn::make('division.name')
                    ->label('Divisi')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Kelas')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('WhatsApp'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Diterima' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Masuk')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('review')
                    ->label('Tinjau')
                    ->icon('heroicon-m-eye')
                    ->url(fn (MemberRegistration $record): string => MemberRegistrationResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('Belum ada pendaftar masuk')
            ->emptyStateDescription('Pendaftar baru dari halaman website akan muncul otomatis di sini.')
            ->emptyStateIcon('heroicon-o-user-plus');
    }
}
