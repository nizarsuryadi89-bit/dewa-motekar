<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\AttendanceResource;
use App\Filament\Resources\ScheduleResource;
use App\Models\Achievement;
use App\Models\Attendance;
use App\Models\Schedule;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PelatihStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->isPelatih() ?? false;
    }

    protected function getStats(): array
    {
        $userId = auth()->id();

        $activeSchedules = Schedule::where('user_id', $userId)
            ->where('is_active', true)
            ->count();

        $monthlyAttendances = Attendance::where('user_id', $userId)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->count();

        $totalAchievements = Achievement::where('user_id', $userId)->count();

        return [
            Stat::make('Jadwal Mengajar Aktif', $activeSchedules)
                ->description('Kelas rutin yang ditugaskan')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary')
                ->url(ScheduleResource::getUrl('index')),

            Stat::make('Absensi Bulan Ini', $monthlyAttendances)
                ->description('Sesi latihan tercatat bulan ini')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('success')
                ->url(AttendanceResource::getUrl('index')),

            Stat::make('Prestasi Tercatat', $totalAchievements)
                ->description('Dokumentasi prestasi binaan')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('warning')
                ->url(AchievementResource::getUrl('index')),
        ];
    }
}
