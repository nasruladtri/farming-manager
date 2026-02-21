<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Farm;
use App\Models\Batch;
use App\Models\EggProduction;
use App\Models\FeedUsage;
use App\Models\Mortality;
use App\Models\HealthRecord;
use App\Models\FeedPrice;
use App\Models\EggPrice;
use App\Observers\AuditLogObserver;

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
        Farm::observe(AuditLogObserver::class);
        Batch::observe(AuditLogObserver::class);
        EggProduction::observe(AuditLogObserver::class);
        FeedUsage::observe(AuditLogObserver::class);
        Mortality::observe(AuditLogObserver::class);
        HealthRecord::observe(AuditLogObserver::class);
        FeedPrice::observe(AuditLogObserver::class);
        EggPrice::observe(AuditLogObserver::class);
    }
}