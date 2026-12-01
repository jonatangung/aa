<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
        try {
            if (Schema::hasTable('settings')) {
                $appSetting = DB::table('settings')->first();
            } else {
                $appSetting = null;
            }
        } catch (\Throwable $e) {
            $appSetting = null;
        }
        View::share('appSetting', $appSetting);
    }
}
