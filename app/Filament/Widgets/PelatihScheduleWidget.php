<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PelatihScheduleWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isPelatih() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Schedule::query()
                    ->where('user_id', auth()->id())
                    ->where('is_active', true)
                    ->orderByRaw("CASE 
                        WHEN day = 'Senin' THEN 1
                        WHEN day = 'Selasa' THEN 2
                        WHEN day = 'Rabu' THEN 3
                        WHEN day = 'Kamis' THEN 4
                        WHEN day = 'Jumat' THEN 5
                        WHEN day = 'Sabtu' THEN 6
                        WHEN day = 'Minggu' THEN 7
                        ELSE 8 END")
                    ->orderBy('start_time', 'asc')
            )
            ->heading('Jadwal Mengajar Anda')
            ->description('Daftar jadwal latihan yang ditugaskan kepada Anda saat ini.')
            ->columns([
                Tables\Columns\TextColumn::make('day')
                    ->label('Hari')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('start_time')
                    ->label('Mulai')
                    ->time('H:i'),
                Tables\Columns\TextColumn::make('end_time')
                    ->label('Selesai')
                    ->time('H:i'),
                Tables\Columns\TextColumn::make('activity')
                    ->label('Kegiatan / Kelas'),
                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->placeholder('-'),
            ])
            ->emptyStateHeading('Belum ada jadwal mengajar')
            ->emptyStateDescription('Jadwal latihan yang ditugaskan kepada Anda akan tampil di sini.')
            ->emptyStateIcon('heroicon-o-calendar-days');
    }
}
