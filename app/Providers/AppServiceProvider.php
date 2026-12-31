<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.frontend', 'home', 'profile', 'costumes', 'legal', 'page', 'service_catalog', 'makeup_catalog'], function ($view): void {
            $request = request();

            if (! $request->attributes->has('_site_setting')) {
                $setting = null;

                try {
                    if (Schema::hasTable('settings')) {
                        $setting = Setting::first();
                    }
                } catch (\Throwable) {
                    $setting = null;
                }

                $request->attributes->set('_site_setting', $setting);
            }

            $view->with('setting', $request->attributes->get('_site_setting'));
        });
    }
}
