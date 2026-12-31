<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EventResource;
use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingEventsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()
                    ->where('event_date', '>=', now()->toDateString())
                    ->orderBy('event_date', 'asc')
                    ->limit(5)
            )
            ->heading('Agenda & Acara Mendatang')
            ->description('Jadwal pementasan dan kegiatan terdekat.')
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Acara')
                    ->weight('semibold')
                    ->limit(32),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(24)
                    ->color('gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Detail')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Event $record): string => EventResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('Belum ada agenda mendatang')
            ->emptyStateDescription('Tambahkan acara atau jadwal pementasan baru agar tampil di beranda.')
            ->emptyStateIcon('heroicon-o-calendar')
            ->emptyStateActions([
                Tables\Actions\Action::make('create_event')
                    ->label('Tambah Agenda')
                    ->url(EventResource::getUrl('create'))
                    ->icon('heroicon-m-plus')
                    ->button(),
            ]);
    }
}
