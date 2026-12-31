<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CostumeResource;
use App\Filament\Resources\InboxResource;
use App\Filament\Resources\MemberRegistrationResource;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Costume;
use App\Models\Event;
use App\Models\Inbox;
use App\Models\MemberRegistration;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $totalRegistrations = MemberRegistration::count();
        $pendingRegistrations = MemberRegistration::where('status', 'Menunggu')->count();
        $acceptedRegistrations = MemberRegistration::where('status', 'Diterima')->count();

        $totalArticles = Article::count();
        $publishedArticles = Article::where('is_published', true)->count();
        $draftArticles = $totalArticles - $publishedArticles;

        $totalCostumes = Costume::count();
        $availableCostumes = Costume::where('is_available', true)->where('stock', '>', 0)->count();
        $activeServices = Service::where('is_available', true)->count();

        $totalAchievements = Achievement::count();
        $upcomingEvents = Event::where('event_date', '>=', now()->toDateString())->count();
        $unreadInboxes = Inbox::where('is_read', false)->count();

        return [
            Stat::make('Pendaftar Anggota', $totalRegistrations)
                ->description("{$pendingRegistrations} menunggu • {$acceptedRegistrations} diterima")
                ->descriptionIcon($pendingRegistrations > 0 ? 'heroicon-m-clock' : 'heroicon-m-check-badge')
                ->color($pendingRegistrations > 0 ? 'warning' : 'success')
                ->url(MemberRegistrationResource::getUrl('index')),

            Stat::make('Artikel & Berita', $totalArticles)
                ->description("{$publishedArticles} terbit • {$draftArticles} draft")
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary')
                ->url(ArticleResource::getUrl('index')),

            Stat::make('Kostum & Layanan', $totalCostumes)
                ->description("{$availableCostumes} kostum siap • {$activeServices} layanan aktif")
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info')
                ->url(CostumeResource::getUrl('index')),

            Stat::make('Prestasi & Agenda', $totalAchievements)
                ->description("{$upcomingEvents} agenda aktif • {$unreadInboxes} pesan baru")
                ->descriptionIcon($unreadInboxes > 0 ? 'heroicon-m-envelope' : 'heroicon-m-trophy')
                ->color($unreadInboxes > 0 ? 'danger' : 'success')
                ->url($unreadInboxes > 0 ? InboxResource::getUrl('index') : AchievementResource::getUrl('index')),
        ];
    }
}
