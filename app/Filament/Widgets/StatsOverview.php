<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\AttendanceResource;
use App\Filament\Resources\CostumeResource;
use App\Filament\Resources\EmployeeResource;
use App\Filament\Resources\InboxResource;
use App\Filament\Resources\MemberRegistrationResource;
use App\Filament\Resources\ProgramResource;
use App\Filament\Resources\StaffResource;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Attendance;
use App\Models\Costume;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Inbox;
use App\Models\MemberRegistration;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Staff;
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
        $totalNonoman = Staff::where('category', 'sanggar')->count();
        $nonomanClasses = Staff::where('category', 'sanggar')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct('class_name')
            ->count('class_name');

        $totalEmployees = Employee::count();
        $pelatihCount = Employee::where('role_type', 'pelatih')->count();
        $karyawanCount = Employee::where('role_type', 'karyawan')->count();
        $manajemenCount = Employee::where('role_type', 'manajemen')->count();

        $totalRegistrations = MemberRegistration::count();
        $pendingRegistrations = MemberRegistration::where('status', 'Menunggu')->count();
        $acceptedRegistrations = MemberRegistration::where('status', 'Diterima')->count();

        $totalAttendances = Attendance::count();
        $activeSchedules = Schedule::where('is_active', true)->count();

        $totalPrograms = Program::count();
        $totalDivisions = Division::count();
        $activeServices = Service::where('is_available', true)->count();

        $totalArticles = Article::count();
        $publishedArticles = Article::where('is_published', true)->count();
        $draftArticles = $totalArticles - $publishedArticles;

        $totalCostumes = Costume::count();
        $availableCostumes = Costume::where('is_available', true)->where('stock', '>', 0)->count();
        $totalGalleries = Gallery::count();

        $totalAchievements = Achievement::count();
        $upcomingEvents = Event::where('event_date', '>=', now()->toDateString())->count();
        $unreadInboxes = Inbox::where('is_read', false)->count();

        return [
            Stat::make('Total Nonoman', number_format($totalNonoman))
                ->description("{$nonomanClasses} kategori kelas aktif")
                ->descriptionIcon('heroicon-m-identification')
                ->color('primary')
                ->url(StaffResource::getUrl('index')),

            Stat::make('Karyawan & Pelatih', number_format($totalEmployees))
                ->description("{$pelatihCount} pelatih • {$karyawanCount} karyawan • {$manajemenCount} manajemen")
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info')
                ->url(EmployeeResource::getUrl('index')),

            Stat::make('Pendaftar Anggota', number_format($totalRegistrations))
                ->description("{$pendingRegistrations} menunggu • {$acceptedRegistrations} diterima")
                ->descriptionIcon($pendingRegistrations > 0 ? 'heroicon-m-clock' : 'heroicon-m-check-badge')
                ->color($pendingRegistrations > 0 ? 'warning' : 'success')
                ->url(MemberRegistrationResource::getUrl('index')),

            Stat::make('Sesi Absensi', number_format($totalAttendances))
                ->description("{$activeSchedules} jadwal latihan aktif")
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('success')
                ->url(AttendanceResource::getUrl('index')),

            Stat::make('Program & Divisi', number_format($totalPrograms))
                ->description("{$totalDivisions} divisi seni • {$activeServices} layanan")
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary')
                ->url(ProgramResource::getUrl('index')),

            Stat::make('Kostum & Galeri', number_format($totalCostumes))
                ->description("{$availableCostumes} kostum siap • {$totalGalleries} foto galeri")
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info')
                ->url(CostumeResource::getUrl('index')),

            Stat::make('Artikel & Berita', number_format($totalArticles))
                ->description("{$publishedArticles} terbit • {$draftArticles} draft")
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('gray')
                ->url(ArticleResource::getUrl('index')),

            Stat::make('Prestasi & Agenda', number_format($totalAchievements))
                ->description("{$upcomingEvents} agenda aktif • {$unreadInboxes} pesan baru")
                ->descriptionIcon($unreadInboxes > 0 ? 'heroicon-m-envelope' : 'heroicon-m-trophy')
                ->color($unreadInboxes > 0 ? 'danger' : 'success')
                ->url($unreadInboxes > 0 ? InboxResource::getUrl('index') : AchievementResource::getUrl('index')),
        ];
    }
}
