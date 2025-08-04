<?php

namespace App\Providers;

use App\Models\daily_report;
use Illuminate\Support\ServiceProvider;
use App\Observers\DailyReportObserver;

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
        daily_report::observe(DailyReportObserver::class);
    }
}
