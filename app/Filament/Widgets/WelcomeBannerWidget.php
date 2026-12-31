<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\AttendanceResource;
use App\Filament\Resources\InboxResource;
use App\Filament\Resources\MemberRegistrationResource;
use App\Models\Inbox;
use App\Models\MemberRegistration;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;

class WelcomeBannerWidget extends Widget
{
    protected static string $view = 'filament.widgets.welcome-banner';

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = auth()->user();
        $hour = now()->hour;

        $greeting = match (true) {
            $hour < 11 => 'Selamat Pagi',
            $hour < 15 => 'Selamat Siang',
            $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        $pendingRegistrations = MemberRegistration::where('status', 'Menunggu')->count();
        $unreadInboxes = $user?->isAdmin() ? Inbox::where('is_read', false)->count() : 0;

        return [
            'user' => $user,
            'isAdmin' => $user?->isAdmin() ?? false,
            'greeting' => $greeting,
            'todayLabel' => Carbon::now()->locale('id')->translatedFormat('l, d F Y'),
            'pendingRegistrations' => $pendingRegistrations,
            'unreadInboxes' => $unreadInboxes,
            'urls' => [
                'registrations' => MemberRegistrationResource::getUrl('index'),
                'createArticle' => $user?->isAdmin() ? ArticleResource::getUrl('create') : null,
                'createAttendance' => AttendanceResource::getUrl('create'),
                'createAchievement' => AchievementResource::getUrl('create'),
                'inboxes' => $user?->isAdmin() ? InboxResource::getUrl('index') : null,
            ],
        ];
    }
}
