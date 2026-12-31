<?php

namespace App\Providers;

use App\Models\VillageSetting;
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
        View::composer('layouts.public', function ($view) {
            $siteSettings = [];

            if (class_exists(VillageSetting::class) && Schema::hasTable('village_settings')) {
                $siteSettings = VillageSetting::query()->pluck('value', 'key')->toArray();
            }

            $view->with('siteSettings', $siteSettings);
        });
    }
}
