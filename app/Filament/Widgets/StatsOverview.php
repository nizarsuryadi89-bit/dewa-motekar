<?php

namespace App\Filament\Widgets;

use App\Models\Achievement;
use App\Models\Article;
use App\Models\MemberRegistration;
use App\Models\Division;
use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\DivisionResource;
use App\Filament\Resources\MemberRegistrationResource;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()->role === 'admin';
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel', Article::count())
                ->description('Artikel yang dipublikasi')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success')
                ->url(ArticleResource::getUrl('index')),
            Stat::make('Total Prestasi', Achievement::count())
                ->description('Prestasi yang diraih')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('primary')
                ->url(AchievementResource::getUrl('index')),
            Stat::make('Total Pendaftar', MemberRegistration::count())
                ->description('Pendaftar keseluruhan')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('warning')
                ->url(MemberRegistrationResource::getUrl('index')),
            Stat::make('Total Divisi/Kelas', Division::count())
                ->description('Divisi Latihan')
                ->descriptionIcon('heroicon-m-rectangle-group')
                ->color('info')
                ->url(DivisionResource::getUrl('index')),
        ];
    }
}
