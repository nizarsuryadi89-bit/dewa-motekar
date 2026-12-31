<?php

namespace App\Providers\Filament;

use App\Filament\Pages\EditProfile;
use App\Models\Setting;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $brandName = 'Dewa Motekar';
        $brandLogo = null;
        $favicon = asset('favicon.ico');

        try {
            if (Schema::hasTable('settings')) {
                $setting = Setting::first();

                if ($setting) {
                    $brandName = $setting->site_name ?: 'Dewa Motekar';

                    if ($setting->logo) {
                        $brandLogo = asset('storage/'.$setting->logo);
                        $favicon = $brandLogo;
                    }
                }
            }
        } catch (\Throwable) {
            // Fall back to default branding when settings table is unavailable.
        }

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(EditProfile::class)
            ->brandName($brandName)
            ->brandLogo(fn () => view('filament.components.brand', [
                'brandName' => $brandName,
                'brandLogo' => $brandLogo,
            ]))
            ->brandLogoHeight('2.75rem')
            ->favicon($favicon)
            ->font('Plus Jakarta Sans', provider: GoogleFontProvider::class)
            ->colors([
                'primary' => Color::hex('#9e1b32'),
                'gray' => Color::Stone,
                'warning' => Color::hex('#b08b48'),
                'success' => Color::Emerald,
                'danger' => Color::Rose,
                'info' => Color::Sky,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17.5rem')
            ->maxContentWidth(MaxWidth::ScreenTwoExtraLarge)
            ->navigationGroups([
                NavigationGroup::make('Operasional Sanggar'),
                NavigationGroup::make('Layanan & Program'),
                NavigationGroup::make('Konten & Publikasi'),
                NavigationGroup::make('Komunikasi & Sistem'),
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Lihat Website')
                    ->url(fn (): string => route('home'))
                    ->icon('heroicon-o-globe-alt')
                    ->openUrlInNewTab(),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.hooks.admin-theme'),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.hooks.view-website-button'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
